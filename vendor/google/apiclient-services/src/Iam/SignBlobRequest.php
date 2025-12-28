<?php


namespace Google\Service\Iam;

class SignBlobRequest extends \Google\Model
{
  
  public $bytesToSign;

  
  public function setBytesToSign($bytesToSign)
  {
    $this->bytesToSign = $bytesToSign;
  }
  
  public function getBytesToSign()
  {
    return $this->bytesToSign;
  }
}


class_alias(SignBlobRequest::class, 'Google_Service_Iam_SignBlobRequest');
