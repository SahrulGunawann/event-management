<?php


namespace Google\Service\AndroidPublisher;

class BatchUpdateOneTimeProductOfferStatesResponse extends \Google\Collection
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


class_alias(BatchUpdateOneTimeProductOfferStatesResponse::class, 'Google_Service_AndroidPublisher_BatchUpdateOneTimeProductOfferStatesResponse');
