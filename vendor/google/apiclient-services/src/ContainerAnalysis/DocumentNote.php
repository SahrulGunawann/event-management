<?php


namespace Google\Service\ContainerAnalysis;

class DocumentNote extends \Google\Model
{
  public $dataLicence;
  public $spdxVersion;

  public function setDataLicence($dataLicence)
  {
    $this->dataLicence = $dataLicence;
  }
  public function getDataLicence()
  {
    return $this->dataLicence;
  }
  public function setSpdxVersion($spdxVersion)
  {
    $this->spdxVersion = $spdxVersion;
  }
  public function getSpdxVersion()
  {
    return $this->spdxVersion;
  }
}


class_alias(DocumentNote::class, 'Google_Service_ContainerAnalysis_DocumentNote');
