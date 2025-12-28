<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSVideoModelArtifactSpec extends \Google\Collection
{
  protected $collection_key = 'exportArtifact';
  protected $exportArtifactType = XPSModelArtifactItem::class;
  protected $exportArtifactDataType = 'array';
  protected $servingArtifactType = XPSModelArtifactItem::class;
  protected $servingArtifactDataType = '';

  
  public function setExportArtifact($exportArtifact)
  {
    $this->exportArtifact = $exportArtifact;
  }
  
  public function getExportArtifact()
  {
    return $this->exportArtifact;
  }
  
  public function setServingArtifact(XPSModelArtifactItem $servingArtifact)
  {
    $this->servingArtifact = $servingArtifact;
  }
  
  public function getServingArtifact()
  {
    return $this->servingArtifact;
  }
}


class_alias(XPSVideoModelArtifactSpec::class, 'Google_Service_CloudNaturalLanguage_XPSVideoModelArtifactSpec');
