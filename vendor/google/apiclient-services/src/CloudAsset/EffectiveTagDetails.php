<?php


namespace Google\Service\CloudAsset;

class EffectiveTagDetails extends \Google\Collection
{
  protected $collection_key = 'effectiveTags';
  
  public $attachedResource;
  protected $effectiveTagsType = Tag::class;
  protected $effectiveTagsDataType = 'array';

  
  public function setAttachedResource($attachedResource)
  {
    $this->attachedResource = $attachedResource;
  }
  
  public function getAttachedResource()
  {
    return $this->attachedResource;
  }
  
  public function setEffectiveTags($effectiveTags)
  {
    $this->effectiveTags = $effectiveTags;
  }
  
  public function getEffectiveTags()
  {
    return $this->effectiveTags;
  }
}


class_alias(EffectiveTagDetails::class, 'Google_Service_CloudAsset_EffectiveTagDetails');
