<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2VertexDatasetResourceReference extends \Google\Model
{
  
  public $datasetResourceName;

  
  public function setDatasetResourceName($datasetResourceName)
  {
    $this->datasetResourceName = $datasetResourceName;
  }
  
  public function getDatasetResourceName()
  {
    return $this->datasetResourceName;
  }
}


class_alias(GooglePrivacyDlpV2VertexDatasetResourceReference::class, 'Google_Service_DLP_GooglePrivacyDlpV2VertexDatasetResourceReference');
