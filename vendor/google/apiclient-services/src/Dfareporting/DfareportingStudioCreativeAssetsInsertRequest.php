<?php


namespace Google\Service\Dfareporting;

class DfareportingStudioCreativeAssetsInsertRequest extends \Google\Model
{
  
  public $studioAccountId;
  
  public $studioAdvertiserId;
  
  public $studioCreativeId;

  
  public function setStudioAccountId($studioAccountId)
  {
    $this->studioAccountId = $studioAccountId;
  }
  
  public function getStudioAccountId()
  {
    return $this->studioAccountId;
  }
  
  public function setStudioAdvertiserId($studioAdvertiserId)
  {
    $this->studioAdvertiserId = $studioAdvertiserId;
  }
  
  public function getStudioAdvertiserId()
  {
    return $this->studioAdvertiserId;
  }
  
  public function setStudioCreativeId($studioCreativeId)
  {
    $this->studioCreativeId = $studioCreativeId;
  }
  
  public function getStudioCreativeId()
  {
    return $this->studioCreativeId;
  }
}


class_alias(DfareportingStudioCreativeAssetsInsertRequest::class, 'Google_Service_Dfareporting_DfareportingStudioCreativeAssetsInsertRequest');
