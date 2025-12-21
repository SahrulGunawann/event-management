<?php


namespace Google\Service\Monitoring;

class JsonPathMatcher extends \Google\Model
{
  
  public const JSON_MATCHER_JSON_PATH_MATCHER_OPTION_UNSPECIFIED = 'JSON_PATH_MATCHER_OPTION_UNSPECIFIED';
  
  public const JSON_MATCHER_EXACT_MATCH = 'EXACT_MATCH';
  
  public const JSON_MATCHER_REGEX_MATCH = 'REGEX_MATCH';
  
  public $jsonMatcher;
  
  public $jsonPath;

  
  public function setJsonMatcher($jsonMatcher)
  {
    $this->jsonMatcher = $jsonMatcher;
  }
  
  public function getJsonMatcher()
  {
    return $this->jsonMatcher;
  }
  
  public function setJsonPath($jsonPath)
  {
    $this->jsonPath = $jsonPath;
  }
  
  public function getJsonPath()
  {
    return $this->jsonPath;
  }
}


class_alias(JsonPathMatcher::class, 'Google_Service_Monitoring_JsonPathMatcher');
