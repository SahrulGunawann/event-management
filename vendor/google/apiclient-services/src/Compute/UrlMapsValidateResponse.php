<?php


namespace Google\Service\Compute;

class UrlMapsValidateResponse extends \Google\Model
{
  protected $resultType = UrlMapValidationResult::class;
  protected $resultDataType = '';

  
  public function setResult(UrlMapValidationResult $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(UrlMapsValidateResponse::class, 'Google_Service_Compute_UrlMapsValidateResponse');
