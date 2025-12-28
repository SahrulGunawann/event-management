<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1ImportProductSetsResponse extends \Google\Collection
{
  protected $collection_key = 'statuses';
  protected $referenceImagesType = GoogleCloudVisionV1p4beta1ReferenceImage::class;
  protected $referenceImagesDataType = 'array';
  protected $statusesType = Status::class;
  protected $statusesDataType = 'array';

  
  public function setReferenceImages($referenceImages)
  {
    $this->referenceImages = $referenceImages;
  }
  
  public function getReferenceImages()
  {
    return $this->referenceImages;
  }
  
  public function setStatuses($statuses)
  {
    $this->statuses = $statuses;
  }
  
  public function getStatuses()
  {
    return $this->statuses;
  }
}


class_alias(GoogleCloudVisionV1p4beta1ImportProductSetsResponse::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1ImportProductSetsResponse');
