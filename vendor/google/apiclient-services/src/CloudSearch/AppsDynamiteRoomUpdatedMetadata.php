<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteRoomUpdatedMetadata extends \Google\Model
{
  protected $groupDetailsMetadataType = AppsDynamiteRoomUpdatedMetadataGroupDetailsUpdatedMetadata::class;
  protected $groupDetailsMetadataDataType = '';
  
  public $groupLinkSharingEnabled;
  protected $initiatorDataType = '';
  
  public $initiatorType;
  
  public $name;
  protected $renameMetadataType = AppsDynamiteRoomUpdatedMetadataRoomRenameMetadata::class;
  protected $renameMetadataDataType = '';
  protected $visibilityType = AppsDynamiteSharedGroupVisibility::class;
  protected $visibilityDataType = '';

  
  public function setGroupDetailsMetadata(AppsDynamiteRoomUpdatedMetadataGroupDetailsUpdatedMetadata $groupDetailsMetadata)
  {
    $this->groupDetailsMetadata = $groupDetailsMetadata;
  }
  
  public function getGroupDetailsMetadata()
  {
    return $this->groupDetailsMetadata;
  }
  
  public function setGroupLinkSharingEnabled($groupLinkSharingEnabled)
  {
    $this->groupLinkSharingEnabled = $groupLinkSharingEnabled;
  }
  
  public function getGroupLinkSharingEnabled()
  {
    return $this->groupLinkSharingEnabled;
  }
  
  public function setInitiator(AppsDynamiteFrontendUser $initiator)
  {
    $this->initiator = $initiator;
  }
  
  public function getInitiator()
  {
    return $this->initiator;
  }
  
  public function setInitiatorType($initiatorType)
  {
    $this->initiatorType = $initiatorType;
  }
  
  public function getInitiatorType()
  {
    return $this->initiatorType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRenameMetadata(AppsDynamiteRoomUpdatedMetadataRoomRenameMetadata $renameMetadata)
  {
    $this->renameMetadata = $renameMetadata;
  }
  
  public function getRenameMetadata()
  {
    return $this->renameMetadata;
  }
  
  public function setVisibility(AppsDynamiteSharedGroupVisibility $visibility)
  {
    $this->visibility = $visibility;
  }
  
  public function getVisibility()
  {
    return $this->visibility;
  }
}


class_alias(AppsDynamiteRoomUpdatedMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteRoomUpdatedMetadata');
