<?php


namespace Google\Service\APIManagement;

class EditTagsApiObservationsRequest extends \Google\Collection
{
  protected $collection_key = 'tagActions';
  
  public $apiObservationId;
  protected $tagActionsType = TagAction::class;
  protected $tagActionsDataType = 'array';

  
  public function setApiObservationId($apiObservationId)
  {
    $this->apiObservationId = $apiObservationId;
  }
  
  public function getApiObservationId()
  {
    return $this->apiObservationId;
  }
  
  public function setTagActions($tagActions)
  {
    $this->tagActions = $tagActions;
  }
  
  public function getTagActions()
  {
    return $this->tagActions;
  }
}


class_alias(EditTagsApiObservationsRequest::class, 'Google_Service_APIManagement_EditTagsApiObservationsRequest');
