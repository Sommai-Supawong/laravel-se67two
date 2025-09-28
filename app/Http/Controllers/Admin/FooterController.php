<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Footer;

class FooterController extends Controller
{
    public function edit()
    {
        $footer = Footer::first(); // We expect only one footer record
        
        if (!$footer) {
            // If no footer exists, create a default one
            $footer = Footer::create([]);
        }
        
        return view('admin.footer.edit', compact('footer'));
    }

    public function update(Request $request)
    {
        $footer = Footer::first();
        
        if (!$footer) {
            $footer = Footer::create([]);
        }

        $validatedData = $request->validate([
            'program_description_th' => 'nullable|string',
            'program_description_en' => 'nullable|string',
            'contact_address_th' => 'nullable|string|max:255',
            'contact_address_en' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'contact_email' => 'nullable|email|max:255',
            'background_color' => 'nullable|string|max:7', // Hex color code
            'text_color' => 'nullable|string|max:7', // Hex color code
            'social_links' => 'nullable|array',
            'social_links.*.name' => 'nullable|string|max:100',
            'social_links.*.url' => 'nullable|url|max:255',
            'social_links.*.icon' => 'nullable|string|max:100',
            'quick_links' => 'nullable|array',
            'quick_links.*.name_th' => 'nullable|string|max:200',
            'quick_links.*.name_en' => 'nullable|string|max:200',
            'quick_links.*.url' => 'nullable|url|max:255',
            'statistics' => 'nullable|array',
            'statistics.*.label_th' => 'nullable|string|max:100',
            'statistics.*.label_en' => 'nullable|string|max:100',
            'statistics.*.value' => 'nullable|string|max:50',
            'copyright_th' => 'nullable|string',
            'copyright_en' => 'nullable|string',
        ]);

        // Process social links
        if (isset($validatedData['social_links'])) {
            $socialLinks = [];
            foreach ($validatedData['social_links'] as $link) {
                if (!empty($link['name']) && !empty($link['url'])) {
                    $socialLinks[] = [
                        'name' => $link['name'],
                        'url' => $link['url'],
                        'icon' => $link['icon'] ?? ''
                    ];
                }
            }
            $validatedData['social_links'] = $socialLinks;
        }

        // Process quick links
        if (isset($validatedData['quick_links'])) {
            $quickLinks = [];
            foreach ($validatedData['quick_links'] as $link) {
                if (!empty($link['name_th']) && !empty($link['url'])) {
                    $quickLinks[] = [
                        'name_th' => $link['name_th'],
                        'name_en' => $link['name_en'] ?? '',
                        'url' => $link['url']
                    ];
                }
            }
            $validatedData['quick_links'] = $quickLinks;
        }

        // Process statistics
        if (isset($validatedData['statistics'])) {
            $statistics = [];
            foreach ($validatedData['statistics'] as $stat) {
                if (!empty($stat['label_th']) && !empty($stat['value'])) {
                    $statistics[] = [
                        'label_th' => $stat['label_th'],
                        'label_en' => $stat['label_en'] ?? '',
                        'value' => $stat['value']
                    ];
                }
            }
            $validatedData['statistics'] = $statistics;
        }

        $footer->update($validatedData);

        return redirect()->route('admin.footer.edit')->with('success', 'Footer information updated successfully.');
    }
}
