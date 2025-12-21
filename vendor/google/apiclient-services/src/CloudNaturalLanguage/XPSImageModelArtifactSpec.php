<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSImageModelArtifactSpec extends \Google\Collection
{
  protected $collection_key = 'exportArtifact';
  protected $checkpointArtifactType = XPSModelArtifactItem::class;
  protected $checkpointArtifactDataType = '';
  protected $exportArtifactType = XPSModelArtifactItem::class;
  protected $exportArtifactDataType = 'array';
  
  public $labelGcsUri;
  protected $servingArtifactType = XPSModelArtifactItem::class;
  protected $servingArtifactDataType = '';
  
  public $tfJsBinaryGcsPrefix;
  
  public $tfLiteMetadataGcsUri;

  
  public function setCheckpointArtifact(XPSModelArtifactItem $checkpointArtifact)
  {
    $this->checkpointArtifact = $checkpointArtifact;
  }
  
  public function getCheckpointArtifact()
  {
    return $this->checkpointArtifact;
  }
  
  public function setExportArtifact($exportArtifact)
  {
    $this->exportArtifact = $exportArtifact;
  }
  
  public function getExportArtifact()
  {
    return $this->exportArtifact;
  }
  
  public function setLabelGcsUri($labelGcsUri)
  {
    $this->labelGcsUri = $labelGcsUri;
  }
  
  public function getLabelGcsUri()
  {
    return $this->labelGcsUri;
  }
  
  public function setServingArtifact(XPSModelArtifactItem $servingArtifact)
  {
    $this->servingArtifact = $servingArtifact;
  }
  
  public function getServingArtifact()
  {
    return $this->servingArtifact;
  }
  
  public function setTfJsBinaryGcsPrefix($tfJsBinaryGcsPrefix)
  {
    $this->tfJsBinaryGcsPrefix = $tfJsBinaryGcsPrefix;
  }
  
  public function getTfJsBinaryGcsPrefix()
  {
    return $this->tfJsBinaryGcsPrefix;
  }
  
  public function setTfLiteMetadataGcsUri($tfLiteMetadataGcsUri)
  {
    $this->tfLiteMetadataGcsUri = $tfLiteMetadataGcsUri;
  }
  
  public function getTfLiteMetadataGcsUri()
  {
    return $this->tfLiteMetadataGcsUri;
  }
}


class_alias(XPSImageModelArtifactSpec::class, 'Google_Service_CloudNaturalLanguage_XPSImageModelArtifactSpec');
