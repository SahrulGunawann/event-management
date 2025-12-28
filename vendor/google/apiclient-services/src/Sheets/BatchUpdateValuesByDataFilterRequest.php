<?php


namespace Google\Service\Sheets;

class BatchUpdateValuesByDataFilterRequest extends \Google\Collection
{
  
  public const RESPONSE_DATE_TIME_RENDER_OPTION_SERIAL_NUMBER = 'SERIAL_NUMBER';
  
  public const RESPONSE_DATE_TIME_RENDER_OPTION_FORMATTED_STRING = 'FORMATTED_STRING';
  
  public const RESPONSE_VALUE_RENDER_OPTION_FORMATTED_VALUE = 'FORMATTED_VALUE';
  
  public const RESPONSE_VALUE_RENDER_OPTION_UNFORMATTED_VALUE = 'UNFORMATTED_VALUE';
  
  public const RESPONSE_VALUE_RENDER_OPTION_FORMULA = 'FORMULA';
  
  public const VALUE_INPUT_OPTION_INPUT_VALUE_OPTION_UNSPECIFIED = 'INPUT_VALUE_OPTION_UNSPECIFIED';
  
  public const VALUE_INPUT_OPTION_RAW = 'RAW';
  
  public const VALUE_INPUT_OPTION_USER_ENTERED = 'USER_ENTERED';
  protected $collection_key = 'data';
  protected $dataType = DataFilterValueRange::class;
  protected $dataDataType = 'array';
  
  public $includeValuesInResponse;
  
  public $responseDateTimeRenderOption;
  
  public $responseValueRenderOption;
  
  public $valueInputOption;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setIncludeValuesInResponse($includeValuesInResponse)
  {
    $this->includeValuesInResponse = $includeValuesInResponse;
  }
  
  public function getIncludeValuesInResponse()
  {
    return $this->includeValuesInResponse;
  }
  
  public function setResponseDateTimeRenderOption($responseDateTimeRenderOption)
  {
    $this->responseDateTimeRenderOption = $responseDateTimeRenderOption;
  }
  
  public function getResponseDateTimeRenderOption()
  {
    return $this->responseDateTimeRenderOption;
  }
  
  public function setResponseValueRenderOption($responseValueRenderOption)
  {
    $this->responseValueRenderOption = $responseValueRenderOption;
  }
  
  public function getResponseValueRenderOption()
  {
    return $this->responseValueRenderOption;
  }
  
  public function setValueInputOption($valueInputOption)
  {
    $this->valueInputOption = $valueInputOption;
  }
  
  public function getValueInputOption()
  {
    return $this->valueInputOption;
  }
}


class_alias(BatchUpdateValuesByDataFilterRequest::class, 'Google_Service_Sheets_BatchUpdateValuesByDataFilterRequest');
