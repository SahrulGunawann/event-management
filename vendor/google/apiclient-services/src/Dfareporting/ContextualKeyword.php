<?php


namespace Google\Service\Dfareporting;

class ContextualKeyword extends \Google\Model
{
  
  public $keyword;

  
  public function setKeyword($keyword)
  {
    $this->keyword = $keyword;
  }
  
  public function getKeyword()
  {
    return $this->keyword;
  }
}


class_alias(ContextualKeyword::class, 'Google_Service_Dfareporting_ContextualKeyword');
