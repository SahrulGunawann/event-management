<?php


namespace Google\Service\Webmasters;

class WmxSitemapContent extends \Google\Model
{
  public $indexed;
  public $submitted;
  public $type;

  public function setIndexed($indexed)
  {
    $this->indexed = $indexed;
  }
  public function getIndexed()
  {
    return $this->indexed;
  }
  public function setSubmitted($submitted)
  {
    $this->submitted = $submitted;
  }
  public function getSubmitted()
  {
    return $this->submitted;
  }
  public function setType($type)
  {
    $this->type = $type;
  }
  public function getType()
  {
    return $this->type;
  }
}


class_alias(WmxSitemapContent::class, 'Google_Service_Webmasters_WmxSitemapContent');
