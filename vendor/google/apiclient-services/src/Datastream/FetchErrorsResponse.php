<?php


namespace Google\Service\Datastream;

class FetchErrorsResponse extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = Error::class;
  protected $errorsDataType = 'array';

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
}


class_alias(FetchErrorsResponse::class, 'Google_Service_Datastream_FetchErrorsResponse');
