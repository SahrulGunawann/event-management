<?php


namespace Google\Service\AndroidManagement;

class TermsAndConditions extends \Google\Model
{
  protected $contentType = UserFacingMessage::class;
  protected $contentDataType = '';
  protected $headerType = UserFacingMessage::class;
  protected $headerDataType = '';

  
  public function setContent(UserFacingMessage $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setHeader(UserFacingMessage $header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
}


class_alias(TermsAndConditions::class, 'Google_Service_AndroidManagement_TermsAndConditions');
