<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2VertexDatasetCollection extends \Google\Model
{
  protected $vertexDatasetRegexesType = GooglePrivacyDlpV2VertexDatasetRegexes::class;
  protected $vertexDatasetRegexesDataType = '';

  
  public function setVertexDatasetRegexes(GooglePrivacyDlpV2VertexDatasetRegexes $vertexDatasetRegexes)
  {
    $this->vertexDatasetRegexes = $vertexDatasetRegexes;
  }
  
  public function getVertexDatasetRegexes()
  {
    return $this->vertexDatasetRegexes;
  }
}


class_alias(GooglePrivacyDlpV2VertexDatasetCollection::class, 'Google_Service_DLP_GooglePrivacyDlpV2VertexDatasetCollection');
