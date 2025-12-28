<?php


namespace Google\Service\CloudSearch;

class ReadReceiptsSettingsUpdatedMetadata extends \Google\Model
{
  
  public $readReceiptsEnabled;

  
  public function setReadReceiptsEnabled($readReceiptsEnabled)
  {
    $this->readReceiptsEnabled = $readReceiptsEnabled;
  }
  
  public function getReadReceiptsEnabled()
  {
    return $this->readReceiptsEnabled;
  }
}


class_alias(ReadReceiptsSettingsUpdatedMetadata::class, 'Google_Service_CloudSearch_ReadReceiptsSettingsUpdatedMetadata');
