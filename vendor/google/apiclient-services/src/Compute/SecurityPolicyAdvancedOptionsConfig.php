<?php


namespace Google\Service\Compute;

class SecurityPolicyAdvancedOptionsConfig extends \Google\Collection
{
  public const JSON_PARSING_DISABLED = 'DISABLED';
  public const JSON_PARSING_STANDARD = 'STANDARD';
  public const JSON_PARSING_STANDARD_WITH_GRAPHQL = 'STANDARD_WITH_GRAPHQL';
  public const LOG_LEVEL_NORMAL = 'NORMAL';
  public const LOG_LEVEL_VERBOSE = 'VERBOSE';
  protected $collection_key = 'userIpRequestHeaders';
  protected $jsonCustomConfigType = SecurityPolicyAdvancedOptionsConfigJsonCustomConfig::class;
  protected $jsonCustomConfigDataType = '';
  
  public $jsonParsing;
  
  public $logLevel;
  
  public $requestBodyInspectionSize;
  
  public $userIpRequestHeaders;

  
  public function setJsonCustomConfig(SecurityPolicyAdvancedOptionsConfigJsonCustomConfig $jsonCustomConfig)
  {
    $this->jsonCustomConfig = $jsonCustomConfig;
  }
  
  public function getJsonCustomConfig()
  {
    return $this->jsonCustomConfig;
  }
  
  public function setJsonParsing($jsonParsing)
  {
    $this->jsonParsing = $jsonParsing;
  }
  
  public function getJsonParsing()
  {
    return $this->jsonParsing;
  }
  
  public function setLogLevel($logLevel)
  {
    $this->logLevel = $logLevel;
  }
  
  public function getLogLevel()
  {
    return $this->logLevel;
  }
  
  public function setRequestBodyInspectionSize($requestBodyInspectionSize)
  {
    $this->requestBodyInspectionSize = $requestBodyInspectionSize;
  }
  
  public function getRequestBodyInspectionSize()
  {
    return $this->requestBodyInspectionSize;
  }
  
  public function setUserIpRequestHeaders($userIpRequestHeaders)
  {
    $this->userIpRequestHeaders = $userIpRequestHeaders;
  }
  
  public function getUserIpRequestHeaders()
  {
    return $this->userIpRequestHeaders;
  }
}


class_alias(SecurityPolicyAdvancedOptionsConfig::class, 'Google_Service_Compute_SecurityPolicyAdvancedOptionsConfig');
