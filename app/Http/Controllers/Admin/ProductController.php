<?php
// app/Http/Controllers/Admin/ProductController.php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request; // ✅ Correct one

class ProductController extends Controller {
    public function index() {
        $products = Product::paginate(15);
        return view('admin.products.index', compact('products'));
    }
    public function create() {
        return view('admin.products.create');
    }
    // public function store(ProductRequest $request) {
    //     $data = $request->validated();
    //     if($request->hasFile('image')) {
    //         $data['image'] = $request->file('image')->store('products','public');
    //     }
    //     Product::create($data);
    //     return redirect()->route('admin.products.index')->with('success','Product created.');
    // }
public function store(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'price'       => 'required|numeric',
        'stock'       => 'required|integer',
        'description' => 'nullable|string',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    $data = [
        'name'        => $request->name,
        'price'       => $request->price,
        'stock'       => $request->stock,
        'description' => $request->description,
    ];

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        
        // Create a unique filename to avoid overwriting
        $imageName = time() . '_' . preg_replace('/\s+/', '_', $image->getClientOriginalName());
        
        // Ensure the folder exists
        $destinationPath = public_path('images/products');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }
        
        // Move the file
        $image->move($destinationPath, $imageName);

        // Save the filename in the database
        $data['image'] = $imageName;
    }

    Product::create($data);

    return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');
}

    public function edit(Product $product) {
        return view('admin.products.edit', compact('product'));
    }
   public function update(ProductRequest $request, Product $product)
{
    $data = $request->validated();

    if ($request->hasFile('image')) {
        $image = $request->file('image');

        // Create a unique filename
        $imageName = time() . '_' . preg_replace('/\s+/', '_', $image->getClientOriginalName());

        // Ensure folder exists
        $destinationPath = public_path('images/products');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        // Move the file
        $image->move($destinationPath, $imageName);

        // Save filename in database
        $data['image'] = $imageName;
    }

    $product->update($data);

    return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
}

    public function destroy(Product $product) {
        $product->delete();
        return back()->with('success','Product deleted.');
    }
}
