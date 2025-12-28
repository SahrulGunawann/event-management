<?php


namespace Google\Service\Docs;

class CreateFooterResponse extends \Google\Model
{
  
  public $footerId;

  
  public function setFooterId($footerId)
  {
    $this->footerId = $footerId;
  }
  
  public function getFooterId()
  {
    return $this->footerId;
  }
}


class_alias(CreateFooterResponse::class, 'Google_Service_Docs_CreateFooterResponse');
