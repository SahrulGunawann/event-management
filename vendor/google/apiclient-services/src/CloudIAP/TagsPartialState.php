<?php


namespace Google\Service\CloudIAP;

class TagsPartialState extends \Google\Collection
{
  protected $collection_key = 'tagKeysToRemove';
  
  public $tagKeysToRemove;
  
  public $tagsToUpsert;

  
  public function setTagKeysToRemove($tagKeysToRemove)
  {
    $this->tagKeysToRemove = $tagKeysToRemove;
  }
  
  public function getTagKeysToRemove()
  {
    return $this->tagKeysToRemove;
  }
  
  public function setTagsToUpsert($tagsToUpsert)
  {
    $this->tagsToUpsert = $tagsToUpsert;
  }
  
  public function getTagsToUpsert()
  {
    return $this->tagsToUpsert;
  }
}


class_alias(TagsPartialState::class, 'Google_Service_CloudIAP_TagsPartialState');
