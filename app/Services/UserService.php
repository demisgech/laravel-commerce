<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;
use Ramsey\Collection\Collection;

class UserService
{
    public function getData()
    {
//        Fetch users
//        return User::query()
//            ->select(['id', 'first_name', 'last_name'])
//            ->where("id", "<", 10)
//            ->get();
//
//        Fetch users with their profiles
//        return User::query()
//            ->select(['users.id', 'users.first_name','users.last_name', 'users.email', 'profiles.bio', 'profiles.phone_number'])
//            ->join("profiles", "users.id", "=", "profiles.id")
//            ->where("profiles.loyalty_points", ">", 100)
//            ->orderBy("users.first_name")
//            ->get();

//        Fetch users with their profiles and addresses
//       return User::query()
//            ->select([
//                'users.id', 'users.first_name', 'users.email',
//                'profiles.bio', 'profiles.loyalty_points',
//                'addresses.street', 'addresses.city', 'addresses.state', 'addresses.zip', 'addresses.country'
//            ])
//            ->leftJoin('profiles', 'users.id', '=', 'profiles.id')
//            ->leftJoin("addresses", 'users.id', '=', 'addresses.user_id')
//            ->orderBy("users.id")
//            ->get();

//        Fetch users with their orders

//        return User::query()
//            ->select([
//                'users.id', 'users.first_name', 'users.email',
//                'orders.id', 'orders.created_at',
//                'order_statuses.name',
//                'order_items.quantity', 'order_items.unit_price'
//            ])
//            ->leftJoin('orders', 'users.id', '=', 'orders.user_id')
//            ->leftJoin('order_statuses', 'orders.order_status_id', '=', 'order_statuses.id')
//            ->leftJoin('order_items', 'orders.id', '=', 'order_items.order_id')
//            ->orderByDesc('orders.created_at')
//            ->get();

//        return DB::table("users")->get();
//        return DB::table('users')
//            ->select(['id','first_name','last_name','email','created_at','updated_at'])
////            ->where('first_name','like','%John%')
//            ->where('first_name','like','%y')
//            ->get();

//        return DB::table("users")
//            ->select("id", "first_name","last_name", "email")
//            ->first();
//        return DB::table("users")
//            ->value("email");

//        Find by id
//        return DB::table("users")->find(1);

//        Retrieve List of single column
//        return DB::table("users")->pluck("first_name");
//        return DB::table("users")->pluck("email","first_name");

//
//        $data = [];
//        DB::table("products")
//            ->select('id','title','quantity','unit_price')
//            ->orderBy("quantity", "desc")
//            ->chunk(10, function ($products) use (&$data) {
//                $data = $products;
//            });
//        return $data;

//        return DB::table("order_items")
//            ->select(["id", "product_id", "quantity", "unit_price"])
//            ->where("quantity", "<=", 12)
//            ->get();

//        Chunk update
//        $data = [];
//        DB::table("order_items")
//            ->chunkById(10, function ($items) use (&$data) {
//                foreach ($items as $item) {
//                    DB::table("order_items")
//                        ->where("id", "=", $item->id)
//                        ->where("quantity", "<=", 2)
//                        ->update(['quantity'=> 10]);
//                }
//                $data = $items;
//            });
//        return $data;

//Aggregating results

//        return [
//            "count" => DB::table("order_items")->count(),
//            "sum" => (float)DB::table("order_items")->sum("unit_price"),
//            "avg" => (float)DB::table("order_items")->avg("unit_price"),
//            "max" => (float)DB::table("order_items")->max("unit_price"),
//            "min" => (float)DB::table("order_items")->min("unit_price"),
//        ];
//        return [
//            "product_count"=>DB::table('products')->count(),
//            "order_count"=>DB::table('orders')->where("user_id",10)->count(),
//            "profile_count"=>DB::table('profiles')->count()
//        ];

//        Simple Join claus
//        return DB::table("users")
//            ->select(["orders.user_id", "users.email", "order_items.order_id", "order_items.quantity", "order_items.unit_price", "products.title"])
//            ->Join("orders", "users.id", "=", "orders.user_id")
//            ->Join("order_items", "orders.id", "=", "order_items.order_id")
//            ->Join("products", "order_items.product_id", "=", "products.id")
//            ->get();

//        Advanced Join clause
//        return DB::table('users')
//            ->join("orders", function (JoinClause $join) {
//                $join->on("users.id", "=", "orders.user_id")
//                    //->orOn()
//                    ->join("order_statuses", function (JoinClause $join) {
//                        $join->on("orders.order_status_id", "=", "order_statuses.id")
//                            ->where("order_statuses.name", "=", "canceled");
//                    });
//            })->get();

// Using subqueries
//        $latest_orders = DB::table("orders")
//            ->select("user_id",DB::raw("MAX(created_at) as last_order_created_at"))
//            ->groupBy("user_id");
//
//        return DB::table("users")
//            ->select("user_id","first_name","email","last_order_created_at")
//            ->joinSub($latest_orders, "latest_orders", function (JoinClause $join) {
//                $join->on("users.id","=","latest_orders.user_id");
//            })->get();

//        return DB::table("orders")
//            ->select(DB::raw("count(*) as order_count, order_status_id"))
//            ->groupBy("order_status_id")
//            ->orderBy("order_count", "DESC")
//            ->get();

//        return DB::table("products")
//            ->selectRaw("SUM(unit_price) as total_price,category_id,categories.name as category_name")
//            ->join("categories", "categories.id", "=", "products.category_id")
//            ->groupBy("category_id")
//            ->get()
//            ->map(function ($row){
//                $row->total_price = (float)$row->total_price;
//                return $row;
//            });

//        return Product::where("unit_price", ">", function (Builder $query) {
//            $query->selectRaw("AVG(unit_price) as avg_price")
//                ->from("products");
//        })->select("id", "title", "unit_price", "quantity")
//            ->get();
//        $user = User::where("id", 10)->first();
//        return $user->orders;
//        return $user->profile;
//        return $user->addresses;
        $users = User::all();
//        return $users->find(10);

        return $users->fresh(with: "profile");
    }
}
