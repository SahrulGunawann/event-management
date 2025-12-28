<?php


namespace Google\Service\Books;

class UsersettingsNotification extends \Google\Model
{
  protected $matchMyInterestsType = UsersettingsNotificationMatchMyInterests::class;
  protected $matchMyInterestsDataType = '';
  protected $moreFromAuthorsType = UsersettingsNotificationMoreFromAuthors::class;
  protected $moreFromAuthorsDataType = '';
  protected $moreFromSeriesType = UsersettingsNotificationMoreFromSeries::class;
  protected $moreFromSeriesDataType = '';
  protected $priceDropType = UsersettingsNotificationPriceDrop::class;
  protected $priceDropDataType = '';
  protected $rewardExpirationsType = UsersettingsNotificationRewardExpirations::class;
  protected $rewardExpirationsDataType = '';

  
  public function setMatchMyInterests(UsersettingsNotificationMatchMyInterests $matchMyInterests)
  {
    $this->matchMyInterests = $matchMyInterests;
  }
  
  public function getMatchMyInterests()
  {
    return $this->matchMyInterests;
  }
  
  public function setMoreFromAuthors(UsersettingsNotificationMoreFromAuthors $moreFromAuthors)
  {
    $this->moreFromAuthors = $moreFromAuthors;
  }
  
  public function getMoreFromAuthors()
  {
    return $this->moreFromAuthors;
  }
  
  public function setMoreFromSeries(UsersettingsNotificationMoreFromSeries $moreFromSeries)
  {
    $this->moreFromSeries = $moreFromSeries;
  }
  
  public function getMoreFromSeries()
  {
    return $this->moreFromSeries;
  }
  
  public function setPriceDrop(UsersettingsNotificationPriceDrop $priceDrop)
  {
    $this->priceDrop = $priceDrop;
  }
  
  public function getPriceDrop()
  {
    return $this->priceDrop;
  }
  
  public function setRewardExpirations(UsersettingsNotificationRewardExpirations $rewardExpirations)
  {
    $this->rewardExpirations = $rewardExpirations;
  }
  
  public function getRewardExpirations()
  {
    return $this->rewardExpirations;
  }
}


class_alias(UsersettingsNotification::class, 'Google_Service_Books_UsersettingsNotification');
