<?php


namespace Google\Service\ArtifactRegistry;

class ExportArtifactRequest extends \Google\Model
{
  
  public $gcsPath;
  
  public $sourceTag;
  
  public $sourceVersion;

  
  public function setGcsPath($gcsPath)
  {
    $this->gcsPath = $gcsPath;
  }
  
  public function getGcsPath()
  {
    return $this->gcsPath;
  }
  
  public function setSourceTag($sourceTag)
  {
    $this->sourceTag = $sourceTag;
  }
  
  public function getSourceTag()
  {
    return $this->sourceTag;
  }
  
  public function setSourceVersion($sourceVersion)
  {
    $this->sourceVersion = $sourceVersion;
  }
  
  public function getSourceVersion()
  {
    return $this->sourceVersion;
  }
}


class_alias(ExportArtifactRequest::class, 'Google_Service_ArtifactRegistry_ExportArtifactRequest');
