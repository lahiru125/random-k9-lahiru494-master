<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
//use Illuminate\Http\Client\Response;

class DogController extends Controller
{
    public function getDog($counter = 0) {
        $dogDetails = array("url"=>null, "fact"=>null, "sizeBytes"=>null, "apiCallsCountForSize"=>null);
        $dogArr = Http::get('https://random.dog/woof.json');
        $factArr = Http::get('https://dog-facts-api.herokuapp.com/api/v1/resources/dogs?number=1'); // NOTE: This API now work for now. But earlier worked.
        $counter++;
        if(isset($dogArr["url"])){ //check if image API not works
            $size = (float)$dogArr['fileSizeBytes'];
            if(($size / 1024) > 300){
                if($counter > 30){ //added a limitation for number of extranal API calls
                    $msg = "Found all recent images are grater than 300kB";
                    return response()->json(['message'=>$msg], 404);
                }else{
                    return $this->getDog($counter);
                }
            }else{
                $url = $dogArr['url'];
                if(isset($factArr[0]['fact'])){
                    $fact = $factArr[0]['fact'];
                }else{
                    // NOTE: Try found another API as optional when 'dog-facts-api' not found
                    $factNewArr = Http::get('https://api.thedogapi.com/v1/images/search?size=med&mime_types=jpg&format=json&has_breeds=true&order=RANDOM&page=0&limit=1');
                    if(isset($factNewArr[0]['breeds'][0]["temperament"])){
                        $fact = $factNewArr[0]['breeds'][0]["temperament"];
                    }else{
                        $fact = "Sample Fact - Main & Optional fact APIs not found";
                    }   
                }
                $dogDetails["url"] = $url;
                $dogDetails["fact"] = $fact;
                $dogDetails["sizeBytes"] = number_format((float)($size / 1024), 2, '.', '') . ' kB';
                $dogDetails["apiCallsCountForSize"] = $counter;

                return response()->json(['dog'=>$dogDetails], 200);
            }
        }else{
            $msg = "Dogs not found";
            return response()->json(['message'=>$msg], 404);
        } 
    }
}
