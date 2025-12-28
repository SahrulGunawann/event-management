<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CryptoReplaceFfxFpeConfig extends \Google\Model
{
  
  public const COMMON_ALPHABET_FFX_COMMON_NATIVE_ALPHABET_UNSPECIFIED = 'FFX_COMMON_NATIVE_ALPHABET_UNSPECIFIED';
  
  public const COMMON_ALPHABET_NUMERIC = 'NUMERIC';
  
  public const COMMON_ALPHABET_HEXADECIMAL = 'HEXADECIMAL';
  
  public const COMMON_ALPHABET_UPPER_CASE_ALPHA_NUMERIC = 'UPPER_CASE_ALPHA_NUMERIC';
  
  public const COMMON_ALPHABET_ALPHA_NUMERIC = 'ALPHA_NUMERIC';
  
  public $commonAlphabet;
  protected $contextType = GooglePrivacyDlpV2FieldId::class;
  protected $contextDataType = '';
  protected $cryptoKeyType = GooglePrivacyDlpV2CryptoKey::class;
  protected $cryptoKeyDataType = '';
  
  public $customAlphabet;
  
  public $radix;
  protected $surrogateInfoTypeType = GooglePrivacyDlpV2InfoType::class;
  protected $surrogateInfoTypeDataType = '';

  
  public function setCommonAlphabet($commonAlphabet)
  {
    $this->commonAlphabet = $commonAlphabet;
  }
  
  public function getCommonAlphabet()
  {
    return $this->commonAlphabet;
  }
  
  public function setContext(GooglePrivacyDlpV2FieldId $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setCryptoKey(GooglePrivacyDlpV2CryptoKey $cryptoKey)
  {
    $this->cryptoKey = $cryptoKey;
  }
  
  public function getCryptoKey()
  {
    return $this->cryptoKey;
  }
  
  public function setCustomAlphabet($customAlphabet)
  {
    $this->customAlphabet = $customAlphabet;
  }
  
  public function getCustomAlphabet()
  {
    return $this->customAlphabet;
  }
  
  public function setRadix($radix)
  {
    $this->radix = $radix;
  }
  
  public function getRadix()
  {
    return $this->radix;
  }
  
  public function setSurrogateInfoType(GooglePrivacyDlpV2InfoType $surrogateInfoType)
  {
    $this->surrogateInfoType = $surrogateInfoType;
  }
  
  public function getSurrogateInfoType()
  {
    return $this->surrogateInfoType;
  }
}


class_alias(GooglePrivacyDlpV2CryptoReplaceFfxFpeConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2CryptoReplaceFfxFpeConfig');
