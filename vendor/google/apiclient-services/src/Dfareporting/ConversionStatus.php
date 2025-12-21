<?php


namespace Google\Service\Dfareporting;

class ConversionStatus extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $conversionType = Conversion::class;
  protected $conversionDataType = '';
  protected $errorsType = ConversionError::class;
  protected $errorsDataType = 'array';
  
  public $kind;

  
  public function setConversion(Conversion $conversion)
  {
    $this->conversion = $conversion;
  }
  
  public function getConversion()
  {
    return $this->conversion;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(ConversionStatus::class, 'Google_Service_Dfareporting_ConversionStatus');
