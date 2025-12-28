<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p1beta1ProductSearchResultsResult extends \Google\Model
{
  
  public $image;
  protected $productType = GoogleCloudVisionV1p1beta1Product::class;
  protected $productDataType = '';
  
  public $score;

  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setProduct(GoogleCloudVisionV1p1beta1Product $product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudVisionV1p1beta1ProductSearchResultsResult::class, 'Google_Service_Vision_GoogleCloudVisionV1p1beta1ProductSearchResultsResult');
