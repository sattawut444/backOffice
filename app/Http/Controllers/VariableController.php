<?php

namespace App\Http\Controllers;

use App\Models\LanguageValues;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class VariableController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function variable_dashboard(Request $request)
    {   
        // Get all records from the LanguageValues table
        $variables = LanguageValues::all();
    
        // Group by the 'page' column
        $groupedVariables = $variables->groupBy('page')->map(function ($items, $key) {
            return [
                'page' => $key,
                'variables' => $items->map(function ($item) {
                    return [
                        'language_values_id' => $item->language_values_id,
                        'variable' => $item->variable,
                        'value_th' => $item->value_th,
                        'value_en' => $item->value_en,
                        'value_zh_cn' => $item->value_zh_cn,
                    ];
                })
            ];
        });
    
        // Pass the grouped variables to the view
        return view('variable.dashboard', ['data' => $groupedVariables->values()]);
    }
    


    public function add_variable(Request $request)
    {
    // Validate the incoming request data
    $validatedData = $request->validate([
        'page' => 'required|string|max:255',
        'varName' => 'required|string|max:255',
        'thaiWord' => 'required|string|max:255',
        'englishWord' => 'nullable|string|max:255',
        'chineseWord' => 'nullable|string|max:255',
    ]);
    
    try {
        // Create a new record in the LanguageValues table
        $save = LanguageValues::create([
            'page' => $validatedData['page'],
            'variable' => $validatedData['varName'],
            'value_th' => $validatedData['thaiWord'],
            'value_en' => $validatedData['englishWord'] ?? null,
            'value_zh_cn' => $validatedData['chineseWord'] ?? null,
        ]);

        // Return a success response (JSON if it's an AJAX request)
        return response()->json([
            'success' => true,
            'message' => 'Variable added successfully',
            'data' => $save,
        ], 201);

    } catch (\Exception $e) {
        // Handle exceptions and return an error response
        return response()->json([
            'success' => false,
            'message' => 'Failed to add variable',
            'error' => $e->getMessage(),
        ], 500);
    }
    }

    public function edit_variable(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'language_values_id' => 'required|integer|exists:language_values,language_values_id',
            'varName' => 'required|string|max:255',
            'thaiWord' => 'required|string|max:255',
            'englishWord' => 'nullable|string|max:255',
            'chineseWord' => 'nullable|string|max:255',
        ]);

        try {
            // Find the variable by ID
            $variable = LanguageValues::findOrFail($validatedData['language_values_id']);

            // Update the variable's values
            $variable->update([
                'variable' => $validatedData['varName'],
                'value_th' => $validatedData['thaiWord'],
                'value_en' => $validatedData['englishWord'] ?? null,
                'value_zh_cn' => $validatedData['chineseWord'] ?? null,
            ]);

            // Return a success response
            return response()->json([
                'success' => true,
                'message' => 'Variable updated successfully',
                'data' => $variable,
            ], 200);

        } catch (\Exception $e) {
            // Handle exceptions and return an error response
            return response()->json([
                'success' => false,
                'message' => 'Failed to update variable',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function delete_variable($id)
    {
        try {
            // Find the variable by ID
            $variable = LanguageValues::findOrFail($id);

            // Delete the variable
            $variable->delete();

            // Return a success response
            return response()->json([
                'success' => true,
                'message' => 'Variable deleted successfully',
            ], 200);

        } catch (\Exception $e) {
            // Handle exceptions and return an error response
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete variable',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function addVariableToPage(Request $request, $page)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'varName' => 'required|string|max:255',
            'thaiWord' => 'required|string|max:255',
            'englishWord' => 'nullable|string|max:255',
            'chineseWord' => 'nullable|string|max:255',
        ]);

        try {
            // Create a new record in the LanguageValues table
            $save = LanguageValues::create([
                'page' => $page,
                'variable' => $validatedData['varName'],
                'value_th' => $validatedData['thaiWord'],
                'value_en' => $validatedData['englishWord'] ?? null,
                'value_zh_cn' => $validatedData['chineseWord'] ?? null,
            ]);

            // Return a success response for the AJAX request
            return response()->json(['success' => true, 'message' => 'Variable added successfully to ' . $page]);

        } catch (\Exception $e) {
            // Handle exceptions and return an error response
            return response()->json(['success' => false, 'message' => 'Failed to add variable: ' . $e->getMessage()], 500);
        }
    }

    public function viewVariablesByPage($page)
    {
        // Retrieve all variables related to the specified page
        $variables = LanguageValues::where('page', $page)->get();

        // Pass the data to the view
        return view('variable.page', compact('page', 'variables'));
    }

    public function addPage(Request $request)
{
    $request->validate([
        'page' => 'required|string|max:255|unique:language_values,page',
    ]);

    try {
        // Insert the new page as a unique entry in the LanguageValues table
        LanguageValues::create([
            'page' => $request->page,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Page added successfully',
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to add page',
            'error' => $e->getMessage(),
        ], 500);
    }
}



}
