<?php


namespace Google\Service\Monitoring;

class ContentMatcher extends \Google\Model
{
  
  public const MATCHER_CONTENT_MATCHER_OPTION_UNSPECIFIED = 'CONTENT_MATCHER_OPTION_UNSPECIFIED';
  
  public const MATCHER_CONTAINS_STRING = 'CONTAINS_STRING';
  
  public const MATCHER_NOT_CONTAINS_STRING = 'NOT_CONTAINS_STRING';
  
  public const MATCHER_MATCHES_REGEX = 'MATCHES_REGEX';
  
  public const MATCHER_NOT_MATCHES_REGEX = 'NOT_MATCHES_REGEX';
  
  public const MATCHER_MATCHES_JSON_PATH = 'MATCHES_JSON_PATH';
  
  public const MATCHER_NOT_MATCHES_JSON_PATH = 'NOT_MATCHES_JSON_PATH';
  
  public $content;
  protected $jsonPathMatcherType = JsonPathMatcher::class;
  protected $jsonPathMatcherDataType = '';
  
  public $matcher;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setJsonPathMatcher(JsonPathMatcher $jsonPathMatcher)
  {
    $this->jsonPathMatcher = $jsonPathMatcher;
  }
  
  public function getJsonPathMatcher()
  {
    return $this->jsonPathMatcher;
  }
  
  public function setMatcher($matcher)
  {
    $this->matcher = $matcher;
  }
  
  public function getMatcher()
  {
    return $this->matcher;
  }
}


class_alias(ContentMatcher::class, 'Google_Service_Monitoring_ContentMatcher');
