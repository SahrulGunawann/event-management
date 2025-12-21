<?php


namespace Google\Service\Vault;

class ExportStats extends \Google\Model
{
  
  public $exportedArtifactCount;
  
  public $sizeInBytes;
  
  public $totalArtifactCount;

  
  public function setExportedArtifactCount($exportedArtifactCount)
  {
    $this->exportedArtifactCount = $exportedArtifactCount;
  }
  
  public function getExportedArtifactCount()
  {
    return $this->exportedArtifactCount;
  }
  
  public function setSizeInBytes($sizeInBytes)
  {
    $this->sizeInBytes = $sizeInBytes;
  }
  
  public function getSizeInBytes()
  {
    return $this->sizeInBytes;
  }
  
  public function setTotalArtifactCount($totalArtifactCount)
  {
    $this->totalArtifactCount = $totalArtifactCount;
  }
  
  public function getTotalArtifactCount()
  {
    return $this->totalArtifactCount;
  }
}


class_alias(ExportStats::class, 'Google_Service_Vault_ExportStats');
