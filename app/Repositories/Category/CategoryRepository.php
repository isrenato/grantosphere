<?php
    /**
     * Created by PhpStorm.
     * User: user
     * Date: 30.10.18
     * Time: 10:51
     */

    namespace App\Repositories\Category;


    use App\Models\Category\Category;
    use App\Models\Client\Address;
    use App\Models\Client\Client;
    use App\Models\Filters\FilterValue;
    use App\Models\Product\Pgroup;
    use App\Models\Product\Product;
    use App\Models\Product\ProductImage;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\App;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
    use Ramsey\Uuid\Uuid;

    class CategoryRepository
    {
        protected $request;

        public function __construct(Request $request)
        {
            $this->request = $request;
        }

        public function store(): Category
        {
            $data = $this->request->all();
            $data['slug'] = Str::slug($data['title']);
            return Category::create($data);
        }

        public function update($id): Category
        {
            $data = $this->request->all();
            $data['slug'] = Str::slug($data['title']);
            $category = Category::findOrFail($id);
            $category->update($data);
            return $category;
        }
    }
