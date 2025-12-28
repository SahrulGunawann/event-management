<?php


namespace Google\Service\Dfareporting;

class ConversionsBatchInsertRequest extends \Google\Collection
{
  protected $collection_key = 'conversions';
  protected $conversionsType = Conversion::class;
  protected $conversionsDataType = 'array';
  protected $encryptionInfoType = EncryptionInfo::class;
  protected $encryptionInfoDataType = '';
  
  public $kind;

  
  public function setConversions($conversions)
  {
    $this->conversions = $conversions;
  }
  
  public function getConversions()
  {
    return $this->conversions;
  }
  
  public function setEncryptionInfo(EncryptionInfo $encryptionInfo)
  {
    $this->encryptionInfo = $encryptionInfo;
  }
  
  public function getEncryptionInfo()
  {
    return $this->encryptionInfo;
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


class_alias(ConversionsBatchInsertRequest::class, 'Google_Service_Dfareporting_ConversionsBatchInsertRequest');
