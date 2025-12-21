<?php


namespace Google\Service\ArtifactRegistry;

class ExportArtifactResponse extends \Google\Model
{
  protected $exportedVersionType = Version::class;
  protected $exportedVersionDataType = '';

  
  public function setExportedVersion(Version $exportedVersion)
  {
    $this->exportedVersion = $exportedVersion;
  }
  
  public function getExportedVersion()
  {
    return $this->exportedVersion;
  }
}


class_alias(ExportArtifactResponse::class, 'Google_Service_ArtifactRegistry_ExportArtifactResponse');
