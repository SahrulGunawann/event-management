<?php


namespace Google\Service\Dfareporting;

class TagSetting extends \Google\Model
{
  
  public const KEYWORD_OPTION_PLACEHOLDER_WITH_LIST_OF_KEYWORDS = 'PLACEHOLDER_WITH_LIST_OF_KEYWORDS';
  
  public const KEYWORD_OPTION_IGNORE = 'IGNORE';
  
  public const KEYWORD_OPTION_GENERATE_SEPARATE_TAG_FOR_EACH_KEYWORD = 'GENERATE_SEPARATE_TAG_FOR_EACH_KEYWORD';
  
  public $additionalKeyValues;
  
  public $includeClickThroughUrls;
  
  public $includeClickTracking;
  
  public $includeUnescapedlpurlMacro;
  
  public $keywordOption;

  
  public function setAdditionalKeyValues($additionalKeyValues)
  {
    $this->additionalKeyValues = $additionalKeyValues;
  }
  
  public function getAdditionalKeyValues()
  {
    return $this->additionalKeyValues;
  }
  
  public function setIncludeClickThroughUrls($includeClickThroughUrls)
  {
    $this->includeClickThroughUrls = $includeClickThroughUrls;
  }
  
  public function getIncludeClickThroughUrls()
  {
    return $this->includeClickThroughUrls;
  }
  
  public function setIncludeClickTracking($includeClickTracking)
  {
    $this->includeClickTracking = $includeClickTracking;
  }
  
  public function getIncludeClickTracking()
  {
    return $this->includeClickTracking;
  }
  
  public function setIncludeUnescapedlpurlMacro($includeUnescapedlpurlMacro)
  {
    $this->includeUnescapedlpurlMacro = $includeUnescapedlpurlMacro;
  }
  
  public function getIncludeUnescapedlpurlMacro()
  {
    return $this->includeUnescapedlpurlMacro;
  }
  
  public function setKeywordOption($keywordOption)
  {
    $this->keywordOption = $keywordOption;
  }
  
  public function getKeywordOption()
  {
    return $this->keywordOption;
  }
}


class_alias(TagSetting::class, 'Google_Service_Dfareporting_TagSetting');
