<?php


namespace Google\Service\AdExchangeBuyerII;

class HtmlContent extends \Google\Model
{
  
  public $height;
  
  public $snippet;
  
  public $width;

  
  public function setHeight($height)
  {
    $this->height = $height;
  }
  
  public function getHeight()
  {
    return $this->height;
  }
  
  public function setSnippet($snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setWidth($width)
  {
    $this->width = $width;
  }
  
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(HtmlContent::class, 'Google_Service_AdExchangeBuyerII_HtmlContent');
