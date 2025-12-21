<?php


namespace Google\Service\Compute;

class Screenshot extends \Google\Model
{
  
  public $contents;
  
  public $kind;

  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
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


class_alias(Screenshot::class, 'Google_Service_Compute_Screenshot');
