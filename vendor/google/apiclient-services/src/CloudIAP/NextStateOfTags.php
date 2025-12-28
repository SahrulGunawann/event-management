<?php


namespace Google\Service\CloudIAP;

class NextStateOfTags extends \Google\Model
{
  protected $tagsFullStateType = TagsFullState::class;
  protected $tagsFullStateDataType = '';
  protected $tagsFullStateForChildResourceType = TagsFullStateForChildResource::class;
  protected $tagsFullStateForChildResourceDataType = '';
  protected $tagsPartialStateType = TagsPartialState::class;
  protected $tagsPartialStateDataType = '';

  
  public function setTagsFullState(TagsFullState $tagsFullState)
  {
    $this->tagsFullState = $tagsFullState;
  }
  
  public function getTagsFullState()
  {
    return $this->tagsFullState;
  }
  
  public function setTagsFullStateForChildResource(TagsFullStateForChildResource $tagsFullStateForChildResource)
  {
    $this->tagsFullStateForChildResource = $tagsFullStateForChildResource;
  }
  
  public function getTagsFullStateForChildResource()
  {
    return $this->tagsFullStateForChildResource;
  }
  
  public function setTagsPartialState(TagsPartialState $tagsPartialState)
  {
    $this->tagsPartialState = $tagsPartialState;
  }
  
  public function getTagsPartialState()
  {
    return $this->tagsPartialState;
  }
}


class_alias(NextStateOfTags::class, 'Google_Service_CloudIAP_NextStateOfTags');
