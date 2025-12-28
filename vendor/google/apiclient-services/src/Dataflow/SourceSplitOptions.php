<?php


namespace Google\Service\Dataflow;

class SourceSplitOptions extends \Google\Model
{
  
  public $desiredBundleSizeBytes;
  
  public $desiredShardSizeBytes;

  
  public function setDesiredBundleSizeBytes($desiredBundleSizeBytes)
  {
    $this->desiredBundleSizeBytes = $desiredBundleSizeBytes;
  }
  
  public function getDesiredBundleSizeBytes()
  {
    return $this->desiredBundleSizeBytes;
  }
  
  public function setDesiredShardSizeBytes($desiredShardSizeBytes)
  {
    $this->desiredShardSizeBytes = $desiredShardSizeBytes;
  }
  
  public function getDesiredShardSizeBytes()
  {
    return $this->desiredShardSizeBytes;
  }
}


class_alias(SourceSplitOptions::class, 'Google_Service_Dataflow_SourceSplitOptions');
