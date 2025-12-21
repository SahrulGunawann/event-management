<?php


namespace Google\Service\Slides;

class UpdateSlidesPositionRequest extends \Google\Collection
{
  protected $collection_key = 'slideObjectIds';
  
  public $insertionIndex;
  
  public $slideObjectIds;

  
  public function setInsertionIndex($insertionIndex)
  {
    $this->insertionIndex = $insertionIndex;
  }
  
  public function getInsertionIndex()
  {
    return $this->insertionIndex;
  }
  
  public function setSlideObjectIds($slideObjectIds)
  {
    $this->slideObjectIds = $slideObjectIds;
  }
  
  public function getSlideObjectIds()
  {
    return $this->slideObjectIds;
  }
}


class_alias(UpdateSlidesPositionRequest::class, 'Google_Service_Slides_UpdateSlidesPositionRequest');
