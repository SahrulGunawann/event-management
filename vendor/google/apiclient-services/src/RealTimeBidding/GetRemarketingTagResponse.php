<?php


namespace Google\Service\RealTimeBidding;

class GetRemarketingTagResponse extends \Google\Model
{
  
  public $snippet;

  
  public function setSnippet($snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
}


class_alias(GetRemarketingTagResponse::class, 'Google_Service_RealTimeBidding_GetRemarketingTagResponse');
