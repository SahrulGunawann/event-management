<?php


namespace Google\Service\FirebaseRules;

class TestCase extends \Google\Collection
{
  
  public const EXPECTATION_EXPECTATION_UNSPECIFIED = 'EXPECTATION_UNSPECIFIED';
  
  public const EXPECTATION_ALLOW = 'ALLOW';
  
  public const EXPECTATION_DENY = 'DENY';
  
  public const EXPRESSION_REPORT_LEVEL_LEVEL_UNSPECIFIED = 'LEVEL_UNSPECIFIED';
  
  public const EXPRESSION_REPORT_LEVEL_NONE = 'NONE';
  
  public const EXPRESSION_REPORT_LEVEL_FULL = 'FULL';
  
  public const EXPRESSION_REPORT_LEVEL_VISITED = 'VISITED';
  
  public const PATH_ENCODING_ENCODING_UNSPECIFIED = 'ENCODING_UNSPECIFIED';
  
  public const PATH_ENCODING_URL_ENCODED = 'URL_ENCODED';
  
  public const PATH_ENCODING_PLAIN = 'PLAIN';
  protected $collection_key = 'functionMocks';
  
  public $expectation;
  
  public $expressionReportLevel;
  protected $functionMocksType = FunctionMock::class;
  protected $functionMocksDataType = 'array';
  
  public $pathEncoding;
  
  public $request;
  
  public $resource;

  
  public function setExpectation($expectation)
  {
    $this->expectation = $expectation;
  }
  
  public function getExpectation()
  {
    return $this->expectation;
  }
  
  public function setExpressionReportLevel($expressionReportLevel)
  {
    $this->expressionReportLevel = $expressionReportLevel;
  }
  
  public function getExpressionReportLevel()
  {
    return $this->expressionReportLevel;
  }
  
  public function setFunctionMocks($functionMocks)
  {
    $this->functionMocks = $functionMocks;
  }
  
  public function getFunctionMocks()
  {
    return $this->functionMocks;
  }
  
  public function setPathEncoding($pathEncoding)
  {
    $this->pathEncoding = $pathEncoding;
  }
  
  public function getPathEncoding()
  {
    return $this->pathEncoding;
  }
  
  public function setRequest($request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(TestCase::class, 'Google_Service_FirebaseRules_TestCase');
