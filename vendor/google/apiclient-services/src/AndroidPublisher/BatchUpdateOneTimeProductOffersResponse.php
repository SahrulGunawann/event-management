<?php


namespace Google\Service\AndroidPublisher;

class BatchUpdateOneTimeProductOffersResponse extends \Google\Collection
{
  protected $collection_key = 'oneTimeProductOffers';
  protected $oneTimeProductOffersType = OneTimeProductOffer::class;
  protected $oneTimeProductOffersDataType = 'array';

  
  public function setOneTimeProductOffers($oneTimeProductOffers)
  {
    $this->oneTimeProductOffers = $oneTimeProductOffers;
  }
  
  public function getOneTimeProductOffers()
  {
    return $this->oneTimeProductOffers;
  }
}


class_alias(BatchUpdateOneTimeProductOffersResponse::class, 'Google_Service_AndroidPublisher_BatchUpdateOneTimeProductOffersResponse');
