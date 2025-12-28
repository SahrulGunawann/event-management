<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1WebDetection extends \Google\Collection
{
  protected $collection_key = 'webEntities';
  protected $bestGuessLabelsType = GoogleCloudVisionV1p4beta1WebDetectionWebLabel::class;
  protected $bestGuessLabelsDataType = 'array';
  protected $fullMatchingImagesType = GoogleCloudVisionV1p4beta1WebDetectionWebImage::class;
  protected $fullMatchingImagesDataType = 'array';
  protected $pagesWithMatchingImagesType = GoogleCloudVisionV1p4beta1WebDetectionWebPage::class;
  protected $pagesWithMatchingImagesDataType = 'array';
  protected $partialMatchingImagesType = GoogleCloudVisionV1p4beta1WebDetectionWebImage::class;
  protected $partialMatchingImagesDataType = 'array';
  protected $visuallySimilarImagesType = GoogleCloudVisionV1p4beta1WebDetectionWebImage::class;
  protected $visuallySimilarImagesDataType = 'array';
  protected $webEntitiesType = GoogleCloudVisionV1p4beta1WebDetectionWebEntity::class;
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


class_alias(GoogleCloudVisionV1p4beta1WebDetection::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1WebDetection');
