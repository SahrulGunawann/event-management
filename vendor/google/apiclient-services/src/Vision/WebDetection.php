<?php


namespace Google\Service\Vision;

class WebDetection extends \Google\Collection
{
  protected $collection_key = 'webEntities';
  protected $bestGuessLabelsType = WebLabel::class;
  protected $bestGuessLabelsDataType = 'array';
  protected $fullMatchingImagesType = WebImage::class;
  protected $fullMatchingImagesDataType = 'array';
  protected $pagesWithMatchingImagesType = WebPage::class;
  protected $pagesWithMatchingImagesDataType = 'array';
  protected $partialMatchingImagesType = WebImage::class;
  protected $partialMatchingImagesDataType = 'array';
  protected $visuallySimilarImagesType = WebImage::class;
  protected $visuallySimilarImagesDataType = 'array';
  protected $webEntitiesType = WebEntity::class;
  protected $webEntitiesDataType = 'array';

  
  public function setBestGuessLabels($bestGuessLabels)
  {
    $this->bestGuessLabels = $bestGuessLabels;
  }
  
  public function getBestGuessLabels()
  {
    return $this->bestGuessLabels;
  }
  
  public function setFullMatchingImages($fullMatchingImages)
  {
    $this->fullMatchingImages = $fullMatchingImages;
  }
  
  public function getFullMatchingImages()
  {
    return $this->fullMatchingImages;
  }
  
  public function setPagesWithMatchingImages($pagesWithMatchingImages)
  {
    $this->pagesWithMatchingImages = $pagesWithMatchingImages;
  }
  
  public function getPagesWithMatchingImages()
  {
    return $this->pagesWithMatchingImages;
  }
  
  public function setPartialMatchingImages($partialMatchingImages)
  {
    $this->partialMatchingImages = $partialMatchingImages;
  }
  
  public function getPartialMatchingImages()
  {
    return $this->partialMatchingImages;
  }
  
  public function setVisuallySimilarImages($visuallySimilarImages)
  {
    $this->visuallySimilarImages = $visuallySimilarImages;
  }
  
  public function getVisuallySimilarImages()
  {
    return $this->visuallySimilarImages;
  }
  
  public function setWebEntities($webEntities)
  {
    $this->webEntities = $webEntities;
  }
  
  public function getWebEntities()
  {
    return $this->webEntities;
  }
}


class_alias(WebDetection::class, 'Google_Service_Vision_WebDetection');
