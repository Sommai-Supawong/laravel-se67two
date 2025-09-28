<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Footer;
use Illuminate\Support\Facades\Validator;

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

        // First, validate all non-URL fields
        $request->validate([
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
            'social_links.*.icon' => 'nullable|string|max:100',
            'quick_links' => 'nullable|array',
            'quick_links.*.name_th' => 'nullable|string|max:200',
            'quick_links.*.name_en' => 'nullable|string|max:200',
            'statistics' => 'nullable|array',
            'statistics.*.label_th' => 'nullable|string|max:100',
            'statistics.*.label_en' => 'nullable|string|max:100',
            'statistics.*.value' => 'nullable|string|max:50',
            'copyright_th' => 'nullable|string',
            'copyright_en' => 'nullable|string',
        ]);

        // Manually validate URL fields only if they are not empty
        $allData = $request->all();
        $validatedData = [];

        // Copy all basic fields
        $validatedData['program_description_th'] = $allData['program_description_th'] ?? null;
        $validatedData['program_description_en'] = $allData['program_description_en'] ?? null;
        $validatedData['contact_address_th'] = $allData['contact_address_th'] ?? null;
        $validatedData['contact_address_en'] = $allData['contact_address_en'] ?? null;
        $validatedData['contact_phone'] = $allData['contact_phone'] ?? null;
        $validatedData['contact_email'] = $allData['contact_email'] ?? null;
        $validatedData['background_color'] = $allData['background_color'] ?? null;
        $validatedData['text_color'] = $allData['text_color'] ?? null;
        $validatedData['statistics'] = $allData['statistics'] ?? null;
        $validatedData['copyright_th'] = $allData['copyright_th'] ?? null;
        $validatedData['copyright_en'] = $allData['copyright_en'] ?? null;

        // Process social links with conditional URL validation
        if (isset($allData['social_links']) && is_array($allData['social_links'])) {
            $validatedSocialLinks = [];
            foreach ($allData['social_links'] as $index => $link) {
                if (isset($link['url']) && !empty(trim($link['url']))) {
                    // Validate URL only if it's provided and not empty
                    $urlValidator = Validator::make(['url' => $link['url']], [
                        'url' => 'url|max:255'
                    ]);
                    
                    if ($urlValidator->fails()) {
                        return redirect()->back()->withErrors(['social_links.' . $index . '.url' => $urlValidator->errors()->first('url')])->withInput();
                    }
                }
                
                $validatedSocialLinks[] = [
                    'name' => $link['name'] ?? null,
                    'url' => $link['url'] ?? null,
                    'icon' => $link['icon'] ?? null
                ];
            }
            $validatedData['social_links'] = $validatedSocialLinks;
        }

        // Process quick links with conditional URL validation
        if (isset($allData['quick_links']) && is_array($allData['quick_links'])) {
            $validatedQuickLinks = [];
            foreach ($allData['quick_links'] as $index => $link) {
                if (isset($link['url']) && !empty(trim($link['url']))) {
                    // Validate URL only if it's provided and not empty
                    $urlValidator = Validator::make(['url' => $link['url']], [
                        'url' => 'url|max:255'
                    ]);
                    
                    if ($urlValidator->fails()) {
                        return redirect()->back()->withErrors(['quick_links.' . $index . '.url' => $urlValidator->errors()->first('url')])->withInput();
                    }
                }
                
                $validatedQuickLinks[] = [
                    'name_th' => $link['name_th'] ?? null,
                    'name_en' => $link['name_en'] ?? null,
                    'url' => $link['url'] ?? null
                ];
            }
            $validatedData['quick_links'] = $validatedQuickLinks;
        }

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
        
        // Explicitly clear the footer cache to ensure updates are visible immediately
        $footer->clearCache();

        return redirect()->route('admin.footer.edit')->with('success', 'Footer information updated successfully.');
    }
}
