<?php


namespace Google\Service\AIPlatformNotebooks;

class DiagnosticConfig extends \Google\Model
{
  
  public $enableCopyHomeFilesFlag;
  
  public $enablePacketCaptureFlag;
  
  public $enableRepairFlag;
  
  public $gcsBucket;
  
  public $relativePath;

  
  public function setEnableCopyHomeFilesFlag($enableCopyHomeFilesFlag)
  {
    $this->enableCopyHomeFilesFlag = $enableCopyHomeFilesFlag;
  }
  
  public function getEnableCopyHomeFilesFlag()
  {
    return $this->enableCopyHomeFilesFlag;
  }
  
  public function setEnablePacketCaptureFlag($enablePacketCaptureFlag)
  {
    $this->enablePacketCaptureFlag = $enablePacketCaptureFlag;
  }
  
  public function getEnablePacketCaptureFlag()
  {
    return $this->enablePacketCaptureFlag;
  }
  
  public function setEnableRepairFlag($enableRepairFlag)
  {
    $this->enableRepairFlag = $enableRepairFlag;
  }
  
  public function getEnableRepairFlag()
  {
    return $this->enableRepairFlag;
  }
  
  public function setGcsBucket($gcsBucket)
  {
    $this->gcsBucket = $gcsBucket;
  }
  
  public function getGcsBucket()
  {
    return $this->gcsBucket;
  }
  
  public function setRelativePath($relativePath)
  {
    $this->relativePath = $relativePath;
  }
  
  public function getRelativePath()
  {
    return $this->relativePath;
  }
}


class_alias(DiagnosticConfig::class, 'Google_Service_AIPlatformNotebooks_DiagnosticConfig');
