<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Participant;
use App\Models\Winner;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function showRegister()
    {
        $events = Event::latest('date')->get();
        return view('participant.register', compact('events'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'participant_id' => 'required|unique:participants',
            'name' => 'required',
            'age' => 'required|integer|min:5|max:100',
            'organization_name' => 'required',
            'email' => 'required|email|unique:participants',
            'phone' => 'required',
            'event_id' => 'required|exists:events,id',
        ]);

        Participant::create($request->all());

        return redirect()->route('participant.register')->with('success', 'You have registered successfully! We look forward to seeing you at the event.');
    }

    public function winners()
    {
        $winners = Winner::with(['participant', 'event' => function ($q) {
            $q->orderBy('date', 'desc');
        }])->latest()->get();

        return view('participant.winners', compact('winners'));
    }

    public function downloadWinnerCertificate(Winner $winner)
    {
        $winner->load(['event.admin', 'participant']);

        $downloadName = str($winner->participant->name)->slug('-') . '-certificate.pdf';
        $pdf = $this->buildWinnerCertificatePdf($winner);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $downloadName . '"',
        ]);
    }

    private function buildWinnerCertificatePdf(Winner $winner): string
    {
        $event = $winner->event;
        $participant = $winner->participant;
        $adminName = $event->admin->organization_name ?? 'Organization';
        $eventMeta = \Illuminate\Support\Carbon::parse($event->date)->format('d F Y');

        if ($event->location) {
            $eventMeta .= ' | ' . $event->location;
        }

        $commands = [];

        $commands[] = '0.93 0.96 1 rg 0 0 842 595 re f';
        $commands[] = '0.06 0.18 0.40 rg 18 18 806 559 re f';
        $commands[] = '1 1 1 rg 34 34 774 527 re f';
        $commands[] = '0.84 0.68 0.29 RG 8 w 34 34 774 527 re S';
        $commands[] = '0.84 0.68 0.29 RG 1 w 48 48 746 499 re S';

        $commands[] = $this->pdfCenteredText('CERTIFICATE', 297, 460, 'F2', 44, [0.08, 0.22, 0.44]);
        $commands[] = $this->pdfCenteredText('OF ACHIEVEMENT', 297, 422, 'F2', 22, [0.77, 0.61, 0.25]);
        $commands[] = '0.84 0.68 0.29 RG 1 w 306 412 m 536 412 l S';

        $commands[] = $this->pdfCenteredText('THIS IS PRESENTED TO', 297, 370, 'F1', 13, [0.71, 0.56, 0.26], 3);
        $commands[] = $this->pdfCenteredText($participant->name, 297, 312, 'F3', 34, [0.05, 0.10, 0.25]);
        $commands[] = '0.75 0.75 0.75 RG 1 w 170 300 m 672 300 l S';

        $commands[] = $this->pdfCenteredText('For outstanding performance in', 297, 262, 'F3', 18, [0.33, 0.33, 0.33]);
        $commands[] = $this->pdfCenteredText($event->name, 297, 222, 'F2', 28, [0.77, 0.61, 0.25]);
        $commands[] = '0.85 0.85 0.85 RG 1 w 210 208 m 632 208 l S';
        $commands[] = $this->pdfCenteredText($eventMeta, 297, 182, 'F1', 16, [0.14, 0.26, 0.44]);

        $commands[] = '0.87 0.76 0.51 RG 1 w 210 110 170 70 re S';
        $commands[] = '0.99 0.98 0.94 rg 210 110 170 70 re f';
        $commands[] = '0.87 0.76 0.51 RG 1 w 462 110 170 70 re S';
        $commands[] = '0.99 0.98 0.94 rg 462 110 170 70 re f';

        $commands[] = $this->pdfText('Grade', 228, 160, 'F1', 11, [0.65, 0.49, 0.17], 2.5);
        $commands[] = '0.74 0.63 0.43 RG 1.5 w 228 132 m 362 132 l S';
        $commands[] = $this->pdfText($winner->result, 228, 138, 'F2', 18, [0.06, 0.16, 0.33]);

        $commands[] = $this->pdfText('Rank', 480, 160, 'F1', 11, [0.65, 0.49, 0.17], 2.5);
        $commands[] = '0.74 0.63 0.43 RG 1.5 w 480 132 m 614 132 l S';
        $commands[] = $this->pdfText((string) $winner->rank, 480, 138, 'F2', 18, [0.06, 0.16, 0.33]);

        $commands[] = '0.55 0.60 0.66 RG 1.2 w 110 70 m 280 70 l S';
        $commands[] = '0.55 0.60 0.66 RG 1.2 w 562 70 m 732 70 l S';
        $commands[] = $this->pdfCenteredText('Signature', 195, 48, 'F3', 20, [0.08, 0.22, 0.44]);
        $commands[] = $this->pdfCenteredText('Event Director', 195, 28, 'F1', 13, [0.30, 0.33, 0.37]);
        $commands[] = $this->pdfCenteredText('Signature', 647, 48, 'F3', 20, [0.08, 0.22, 0.44]);
        $commands[] = $this->pdfCenteredText($adminName, 647, 28, 'F1', 13, [0.30, 0.33, 0.37]);

        $stream = implode("\n", $commands);
        $length = strlen($stream);

        $objects = [];
        $objects[] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[] = '<< /Type /Pages /Kids [3 0 R] /Count 1 >>';
        $objects[] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Resources << /Font << /F1 4 0 R /F2 5 0 R /F3 6 0 R >> >> /Contents 7 0 R >>';
        $objects[] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objects[] = '<< /Type /Font /Subtype /Type1 /BaseFont /Times-Bold >>';
        $objects[] = '<< /Type /Font /Subtype /Type1 /BaseFont /Times-Italic >>';
        $objects[] = "<< /Length {$length} >>\nstream\n{$stream}\nendstream";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1) . " 0 obj\n{$object}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer << /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    private function pdfText(string $text, float $x, float $y, string $font, int $size, array $rgb, float $charSpace = 0): string
    {
        $escaped = $this->pdfEscape($text);

        return sprintf(
            "BT /%s %d Tf %.3F %.3F %.3F rg %.2F Tc 1 0 0 1 %.2F %.2F Tm (%s) Tj ET",
            $font,
            $size,
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $charSpace,
            $x,
            $y,
            $escaped
        );
    }

    private function pdfCenteredText(string $text, float $centerX, float $y, string $font, int $size, array $rgb, float $charSpace = 0): string
    {
        $estimatedWidth = $this->estimatePdfTextWidth($text, $size, $charSpace);
        $x = $centerX - ($estimatedWidth / 2);

        return $this->pdfText($text, $x, $y, $font, $size, $rgb, $charSpace);
    }

    private function estimatePdfTextWidth(string $text, int $size, float $charSpace = 0): float
    {
        $length = mb_strlen($text);
        $baseWidth = $length * $size * 0.52;

        if ($length > 1) {
            $baseWidth += ($length - 1) * $charSpace;
        }

        return $baseWidth;
    }

    private function pdfEscape(string $text): string
    {
        return str_replace(
            ['\\', '(', ')', "\r", "\n"],
            ['\\\\', '\(', '\)', '', ' '],
            $text
        );
    }
}
