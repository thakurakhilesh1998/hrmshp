<?php
namespace App\Http\Controllers;
use App\Models\PostingPlace;
use Illuminate\Http\Request;

class PostingPlaceController extends Controller
{
    public function index()
    {
        return view('posting_places.index', [
            'postingPlaces' => PostingPlace::orderBy('id')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'district' => 'required',
            'level'    => 'required',
        ]);

        PostingPlace::create($request->only('name', 'district', 'level'));

        return back()->with('success', 'Place of posting added successfully.');
    }

    public function update(Request $request, PostingPlace $postingPlace)
    {
        $request->validate([
            'name'     => 'required',
            'district' => 'required',
            'level'    => 'required',
        ]);

        $postingPlace->update($request->only('name', 'district', 'level'));

        return back()->with('success', 'Place of posting updated successfully.');
    }

    public function destroy(PostingPlace $postingPlace)
    {
        $postingPlace->delete();

        return back()->with('success', 'Place of posting deleted successfully.');
    }
}
?>