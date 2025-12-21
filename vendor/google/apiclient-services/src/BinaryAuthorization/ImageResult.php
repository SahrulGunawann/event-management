<?php


namespace Google\Service\BinaryAuthorization;

class ImageResult extends \Google\Model
{
  
  public const VERDICT_IMAGE_VERDICT_UNSPECIFIED = 'IMAGE_VERDICT_UNSPECIFIED';
  
  public const VERDICT_CONFORMANT = 'CONFORMANT';
  
  public const VERDICT_NON_CONFORMANT = 'NON_CONFORMANT';
  
  public const VERDICT_ERROR = 'ERROR';
  protected $allowlistResultType = AllowlistResult::class;
  protected $allowlistResultDataType = '';
  protected $checkSetResultType = CheckSetResult::class;
  protected $checkSetResultDataType = '';
  
  public $explanation;
  
  public $imageUri;
  
  public $verdict;

  
  public function setAllowlistResult(AllowlistResult $allowlistResult)
  {
    $this->allowlistResult = $allowlistResult;
  }
  
  public function getAllowlistResult()
  {
    return $this->allowlistResult;
  }
  
  public function setCheckSetResult(CheckSetResult $checkSetResult)
  {
    $this->checkSetResult = $checkSetResult;
  }
  
  public function getCheckSetResult()
  {
    return $this->checkSetResult;
  }
  
  public function setExplanation($explanation)
  {
    $this->explanation = $explanation;
  }
  
  public function getExplanation()
  {
    return $this->explanation;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
  
  public function setVerdict($verdict)
  {
    $this->verdict = $verdict;
  }
  
  public function getVerdict()
  {
    return $this->verdict;
  }
}


class_alias(ImageResult::class, 'Google_Service_BinaryAuthorization_ImageResult');
