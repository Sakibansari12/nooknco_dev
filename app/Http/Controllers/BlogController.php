<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\TblBlog;
use App\Models\TblLocation;
use App\Models\HomeFooterBanner;


class BlogController extends Controller{


    public function blogs(){
    
        // Get the search query from the URL parameter
        $query = TblBlog::query();
        $blogs = $query->where('status', 1)->orderBy('position', 'asc')->paginate(3);
        // Return the view with the filtered or all blogs
        
        
           $pagename = 'blogs.php'; 
         $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
          $home_footer_banners = HomeFooterBanner::get(); 
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
        $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
        return $home_footer_banner;
        });
        
   
        return view('websitefrontend.blog.blogs', compact('blogs','pagename','location_data','home_footer_banners'));
    }


    public function searchBlog(Request $request){
        // Get the search query from the URL parameter

        $searchQuery = $request->str;
        $query = TblBlog::query();
        $query->when($searchQuery != '', function ($q) use ($searchQuery) {
            return $q->where('title', 'like', '%' . $searchQuery . '%');
        });
        $blogs = $query->where('status', 1)->orderBy('position', 'asc')->paginate(3);
        $html = view('frontend.blog.search-blog', compact('blogs'));

        // Return the view with the filtered or all blogs
        return $html;
    }

    public function blogdetails($slug){
        // Retrieve the blog from the database based on the provided id
        $blog = TblBlog::where('slug', $slug)->where('status', 1)->orderBy('position', 'asc')->firstOrFail();
        $latestBlogs = TblBlog::where('status', 1)->whereNull('deleted_at')->orderBy('position', 'asc')->latest()->take(3)->get();
        // Pass the retrieved blog to the view
        return view('frontend.blog.blog_details', ['blog' => $blog , 'latestBlogs' => $latestBlogs]);
    }
}
