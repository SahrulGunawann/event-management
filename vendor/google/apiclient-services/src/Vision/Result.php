<?php


namespace Google\Service\Vision;

class Result extends \Google\Model
{
  
  public $image;
  protected $productType = Product::class;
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
  
  public function setProduct(Product $product)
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


class_alias(Result::class, 'Google_Service_Vision_Result');
