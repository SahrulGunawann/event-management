<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedCallMetadata extends \Google\Model
{
  protected $meetMetadataType = AppsDynamiteSharedMeetMetadata::class;
  protected $meetMetadataDataType = '';

  
  public function setMeetMetadata(AppsDynamiteSharedMeetMetadata $meetMetadata)
  {
    $this->meetMetadata = $meetMetadata;
  }
  
  public function getMeetMetadata()
  {
    return $this->meetMetadata;
  }
}


class_alias(AppsDynamiteSharedCallMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteSharedCallMetadata');
