<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p2beta1WebDetectionWebPage extends \Google\Collection
{
  protected $collection_key = 'partialMatchingImages';
  protected $fullMatchingImagesType = GoogleCloudVisionV1p2beta1WebDetectionWebImage::class;
  protected $fullMatchingImagesDataType = 'array';
  
  public $pageTitle;
  protected $partialMatchingImagesType = GoogleCloudVisionV1p2beta1WebDetectionWebImage::class;
  protected $partialMatchingImagesDataType = 'array';
  
  public $score;
  
  public $url;

  
  public function setFullMatchingImages($fullMatchingImages)
  {
    $this->fullMatchingImages = $fullMatchingImages;
  }
  
  public function getFullMatchingImages()
  {
    return $this->fullMatchingImages;
  }
  
  public function setPageTitle($pageTitle)
  {
    $this->pageTitle = $pageTitle;
  }
  
  public function getPageTitle()
  {
    return $this->pageTitle;
  }
  
  public function setPartialMatchingImages($partialMatchingImages)
  {
    $this->partialMatchingImages = $partialMatchingImages;
  }
  
  public function getPartialMatchingImages()
  {
    return $this->partialMatchingImages;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(GoogleCloudVisionV1p2beta1WebDetectionWebPage::class, 'Google_Service_Vision_GoogleCloudVisionV1p2beta1WebDetectionWebPage');
