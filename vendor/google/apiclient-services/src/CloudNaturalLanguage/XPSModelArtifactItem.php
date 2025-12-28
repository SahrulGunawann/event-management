<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSModelArtifactItem extends \Google\Model
{
  
  public const ARTIFACT_FORMAT_ARTIFACT_FORMAT_UNSPECIFIED = 'ARTIFACT_FORMAT_UNSPECIFIED';
  
  public const ARTIFACT_FORMAT_TF_CHECKPOINT = 'TF_CHECKPOINT';
  
  public const ARTIFACT_FORMAT_TF_SAVED_MODEL = 'TF_SAVED_MODEL';
  
  public const ARTIFACT_FORMAT_TF_LITE = 'TF_LITE';
  
  public const ARTIFACT_FORMAT_EDGE_TPU_TF_LITE = 'EDGE_TPU_TF_LITE';
  
  public const ARTIFACT_FORMAT_TF_JS = 'TF_JS';
  
  public const ARTIFACT_FORMAT_CORE_ML = 'CORE_ML';
  
  public $artifactFormat;
  
  public $gcsUri;

  
  public function setArtifactFormat($artifactFormat)
  {
    $this->artifactFormat = $artifactFormat;
  }
  
  public function getArtifactFormat()
  {
    return $this->artifactFormat;
  }
  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
}


class_alias(XPSModelArtifactItem::class, 'Google_Service_CloudNaturalLanguage_XPSModelArtifactItem');
