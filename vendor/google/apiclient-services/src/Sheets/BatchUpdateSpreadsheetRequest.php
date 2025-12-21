<?php


namespace Google\Service\Sheets;

class BatchUpdateSpreadsheetRequest extends \Google\Collection
{
  protected $collection_key = 'responseRanges';
  
  public $includeSpreadsheetInResponse;
  protected $requestsType = Request::class;
  protected $requestsDataType = 'array';
  
  public $responseIncludeGridData;
  
  public $responseRanges;

  
  public function setIncludeSpreadsheetInResponse($includeSpreadsheetInResponse)
  {
    $this->includeSpreadsheetInResponse = $includeSpreadsheetInResponse;
  }
  
  public function getIncludeSpreadsheetInResponse()
  {
    return $this->includeSpreadsheetInResponse;
  }
  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
  
  public function setResponseIncludeGridData($responseIncludeGridData)
  {
    $this->responseIncludeGridData = $responseIncludeGridData;
  }
  
  public function getResponseIncludeGridData()
  {
    return $this->responseIncludeGridData;
  }
  
  public function setResponseRanges($responseRanges)
  {
    $this->responseRanges = $responseRanges;
  }
  
  public function getResponseRanges()
  {
    return $this->responseRanges;
  }
}


class_alias(BatchUpdateSpreadsheetRequest::class, 'Google_Service_Sheets_BatchUpdateSpreadsheetRequest');
