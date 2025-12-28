<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteRoomUpdatedMetadataGroupDetailsUpdatedMetadata extends \Google\Model
{
  protected $newGroupDetailsType = AppsDynamiteSharedGroupDetails::class;
  protected $newGroupDetailsDataType = '';
  protected $prevGroupDetailsType = AppsDynamiteSharedGroupDetails::class;
  protected $prevGroupDetailsDataType = '';

  
  public function setNewGroupDetails(AppsDynamiteSharedGroupDetails $newGroupDetails)
  {
    $this->newGroupDetails = $newGroupDetails;
  }
  
  public function getNewGroupDetails()
  {
    return $this->newGroupDetails;
  }
  
  public function setPrevGroupDetails(AppsDynamiteSharedGroupDetails $prevGroupDetails)
  {
    $this->prevGroupDetails = $prevGroupDetails;
  }
  
  public function getPrevGroupDetails()
  {
    return $this->prevGroupDetails;
  }
}


class_alias(AppsDynamiteRoomUpdatedMetadataGroupDetailsUpdatedMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteRoomUpdatedMetadataGroupDetailsUpdatedMetadata');
