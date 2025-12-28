<?php


namespace Google\Service\Digitalassetlinks;

class BulkCheckResponse extends \Google\Collection
{
  
  public const BULK_ERROR_CODE_ERROR_CODE_UNSPECIFIED = 'ERROR_CODE_UNSPECIFIED';
  
  public const BULK_ERROR_CODE_ERROR_CODE_INVALID_QUERY = 'ERROR_CODE_INVALID_QUERY';
  
  public const BULK_ERROR_CODE_ERROR_CODE_FETCH_ERROR = 'ERROR_CODE_FETCH_ERROR';
  
  public const BULK_ERROR_CODE_ERROR_CODE_FAILED_SSL_VALIDATION = 'ERROR_CODE_FAILED_SSL_VALIDATION';
  
  public const BULK_ERROR_CODE_ERROR_CODE_REDIRECT = 'ERROR_CODE_REDIRECT';
  
  public const BULK_ERROR_CODE_ERROR_CODE_TOO_LARGE = 'ERROR_CODE_TOO_LARGE';
  
  public const BULK_ERROR_CODE_ERROR_CODE_MALFORMED_HTTP_RESPONSE = 'ERROR_CODE_MALFORMED_HTTP_RESPONSE';
  
  public const BULK_ERROR_CODE_ERROR_CODE_WRONG_CONTENT_TYPE = 'ERROR_CODE_WRONG_CONTENT_TYPE';
  
  public const BULK_ERROR_CODE_ERROR_CODE_MALFORMED_CONTENT = 'ERROR_CODE_MALFORMED_CONTENT';
  
  public const BULK_ERROR_CODE_ERROR_CODE_SECURE_ASSET_INCLUDES_INSECURE = 'ERROR_CODE_SECURE_ASSET_INCLUDES_INSECURE';
  
  public const BULK_ERROR_CODE_ERROR_CODE_FETCH_BUDGET_EXHAUSTED = 'ERROR_CODE_FETCH_BUDGET_EXHAUSTED';
  protected $collection_key = 'checkResults';
  
  public $bulkErrorCode;
  protected $checkResultsType = CheckResponse::class;
  protected $checkResultsDataType = 'array';

  
  public function setBulkErrorCode($bulkErrorCode)
  {
    $this->bulkErrorCode = $bulkErrorCode;
  }
  
  public function getBulkErrorCode()
  {
    return $this->bulkErrorCode;
  }
  
  public function setCheckResults($checkResults)
  {
    $this->checkResults = $checkResults;
  }
  
  public function getCheckResults()
  {
    return $this->checkResults;
  }
}


class_alias(BulkCheckResponse::class, 'Google_Service_Digitalassetlinks_BulkCheckResponse');
