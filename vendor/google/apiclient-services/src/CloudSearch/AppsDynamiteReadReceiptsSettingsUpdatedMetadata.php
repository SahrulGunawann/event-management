<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteReadReceiptsSettingsUpdatedMetadata extends \Google\Model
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


class_alias(AppsDynamiteReadReceiptsSettingsUpdatedMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteReadReceiptsSettingsUpdatedMetadata');
