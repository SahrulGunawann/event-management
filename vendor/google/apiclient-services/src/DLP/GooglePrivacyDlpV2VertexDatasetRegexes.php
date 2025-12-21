<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2VertexDatasetRegexes extends \Google\Collection
{
  protected $collection_key = 'patterns';
  protected $patternsType = GooglePrivacyDlpV2VertexDatasetRegex::class;
  protected $patternsDataType = 'array';

  
  public function setPatterns($patterns)
  {
    $this->patterns = $patterns;
  }
  
  public function getPatterns()
  {
    return $this->patterns;
  }
}


class_alias(GooglePrivacyDlpV2VertexDatasetRegexes::class, 'Google_Service_DLP_GooglePrivacyDlpV2VertexDatasetRegexes');
