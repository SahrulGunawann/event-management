<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2VertexDatasetRegex extends \Google\Model
{
  
  public $projectIdRegex;

  
  public function setProjectIdRegex($projectIdRegex)
  {
    $this->projectIdRegex = $projectIdRegex;
  }
  
  public function getProjectIdRegex()
  {
    return $this->projectIdRegex;
  }
}


class_alias(GooglePrivacyDlpV2VertexDatasetRegex::class, 'Google_Service_DLP_GooglePrivacyDlpV2VertexDatasetRegex');
