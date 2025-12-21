<?php


namespace Google\Service\MyBusinessLodging;

class Activities extends \Google\Model
{
  
  public const BEACH_ACCESS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BEACH_ACCESS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BEACH_ACCESS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BEACH_ACCESS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const BEACH_FRONT_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BEACH_FRONT_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BEACH_FRONT_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BEACH_FRONT_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const BICYCLE_RENTAL_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BICYCLE_RENTAL_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BICYCLE_RENTAL_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BICYCLE_RENTAL_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const BOUTIQUE_STORES_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BOUTIQUE_STORES_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BOUTIQUE_STORES_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BOUTIQUE_STORES_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const CASINO_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const CASINO_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const CASINO_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const CASINO_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const FREE_BICYCLE_RENTAL_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const FREE_BICYCLE_RENTAL_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const FREE_BICYCLE_RENTAL_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const FREE_BICYCLE_RENTAL_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const FREE_WATERCRAFT_RENTAL_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const FREE_WATERCRAFT_RENTAL_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const FREE_WATERCRAFT_RENTAL_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const FREE_WATERCRAFT_RENTAL_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const GAME_ROOM_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const GAME_ROOM_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const GAME_ROOM_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const GAME_ROOM_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const GOLF_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const GOLF_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const GOLF_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const GOLF_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const HORSEBACK_RIDING_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const HORSEBACK_RIDING_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const HORSEBACK_RIDING_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const HORSEBACK_RIDING_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const NIGHTCLUB_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const NIGHTCLUB_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const NIGHTCLUB_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const NIGHTCLUB_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const PRIVATE_BEACH_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const PRIVATE_BEACH_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const PRIVATE_BEACH_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const PRIVATE_BEACH_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const SCUBA_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const SCUBA_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const SCUBA_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const SCUBA_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const SNORKELING_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const SNORKELING_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const SNORKELING_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const SNORKELING_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const TENNIS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const TENNIS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const TENNIS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const TENNIS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const WATER_SKIING_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const WATER_SKIING_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const WATER_SKIING_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const WATER_SKIING_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const WATERCRAFT_RENTAL_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const WATERCRAFT_RENTAL_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const WATERCRAFT_RENTAL_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const WATERCRAFT_RENTAL_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $beachAccess;
  
  public $beachAccessException;
  
  public $beachFront;
  
  public $beachFrontException;
  
  public $bicycleRental;
  
  public $bicycleRentalException;
  
  public $boutiqueStores;
  
  public $boutiqueStoresException;
  
  public $casino;
  
  public $casinoException;
  
  public $freeBicycleRental;
  
  public $freeBicycleRentalException;
  
  public $freeWatercraftRental;
  
  public $freeWatercraftRentalException;
  
  public $gameRoom;
  
  public $gameRoomException;
  
  public $golf;
  
  public $golfException;
  
  public $horsebackRiding;
  
  public $horsebackRidingException;
  
  public $nightclub;
  
  public $nightclubException;
  
  public $privateBeach;
  
  public $privateBeachException;
  
  public $scuba;
  
  public $scubaException;
  
  public $snorkeling;
  
  public $snorkelingException;
  
  public $tennis;
  
  public $tennisException;
  
  public $waterSkiing;
  
  public $waterSkiingException;
  
  public $watercraftRental;
  
  public $watercraftRentalException;

  
  public function setBeachAccess($beachAccess)
  {
    $this->beachAccess = $beachAccess;
  }
  
  public function getBeachAccess()
  {
    return $this->beachAccess;
  }
  
  public function setBeachAccessException($beachAccessException)
  {
    $this->beachAccessException = $beachAccessException;
  }
  
  public function getBeachAccessException()
  {
    return $this->beachAccessException;
  }
  
  public function setBeachFront($beachFront)
  {
    $this->beachFront = $beachFront;
  }
  
  public function getBeachFront()
  {
    return $this->beachFront;
  }
  
  public function setBeachFrontException($beachFrontException)
  {
    $this->beachFrontException = $beachFrontException;
  }
  
  public function getBeachFrontException()
  {
    return $this->beachFrontException;
  }
  
  public function setBicycleRental($bicycleRental)
  {
    $this->bicycleRental = $bicycleRental;
  }
  
  public function getBicycleRental()
  {
    return $this->bicycleRental;
  }
  
  public function setBicycleRentalException($bicycleRentalException)
  {
    $this->bicycleRentalException = $bicycleRentalException;
  }
  
  public function getBicycleRentalException()
  {
    return $this->bicycleRentalException;
  }
  
  public function setBoutiqueStores($boutiqueStores)
  {
    $this->boutiqueStores = $boutiqueStores;
  }
  
  public function getBoutiqueStores()
  {
    return $this->boutiqueStores;
  }
  
  public function setBoutiqueStoresException($boutiqueStoresException)
  {
    $this->boutiqueStoresException = $boutiqueStoresException;
  }
  
  public function getBoutiqueStoresException()
  {
    return $this->boutiqueStoresException;
  }
  
  public function setCasino($casino)
  {
    $this->casino = $casino;
  }
  
  public function getCasino()
  {
    return $this->casino;
  }
  
  public function setCasinoException($casinoException)
  {
    $this->casinoException = $casinoException;
  }
  
  public function getCasinoException()
  {
    return $this->casinoException;
  }
  
  public function setFreeBicycleRental($freeBicycleRental)
  {
    $this->freeBicycleRental = $freeBicycleRental;
  }
  
  public function getFreeBicycleRental()
  {
    return $this->freeBicycleRental;
  }
  
  public function setFreeBicycleRentalException($freeBicycleRentalException)
  {
    $this->freeBicycleRentalException = $freeBicycleRentalException;
  }
  
  public function getFreeBicycleRentalException()
  {
    return $this->freeBicycleRentalException;
  }
  
  public function setFreeWatercraftRental($freeWatercraftRental)
  {
    $this->freeWatercraftRental = $freeWatercraftRental;
  }
  
  public function getFreeWatercraftRental()
  {
    return $this->freeWatercraftRental;
  }
  
  public function setFreeWatercraftRentalException($freeWatercraftRentalException)
  {
    $this->freeWatercraftRentalException = $freeWatercraftRentalException;
  }
  
  public function getFreeWatercraftRentalException()
  {
    return $this->freeWatercraftRentalException;
  }
  
  public function setGameRoom($gameRoom)
  {
    $this->gameRoom = $gameRoom;
  }
  
  public function getGameRoom()
  {
    return $this->gameRoom;
  }
  
  public function setGameRoomException($gameRoomException)
  {
    $this->gameRoomException = $gameRoomException;
  }
  
  public function getGameRoomException()
  {
    return $this->gameRoomException;
  }
  
  public function setGolf($golf)
  {
    $this->golf = $golf;
  }
  
  public function getGolf()
  {
    return $this->golf;
  }
  
  public function setGolfException($golfException)
  {
    $this->golfException = $golfException;
  }
  
  public function getGolfException()
  {
    return $this->golfException;
  }
  
  public function setHorsebackRiding($horsebackRiding)
  {
    $this->horsebackRiding = $horsebackRiding;
  }
  
  public function getHorsebackRiding()
  {
    return $this->horsebackRiding;
  }
  
  public function setHorsebackRidingException($horsebackRidingException)
  {
    $this->horsebackRidingException = $horsebackRidingException;
  }
  
  public function getHorsebackRidingException()
  {
    return $this->horsebackRidingException;
  }
  
  public function setNightclub($nightclub)
  {
    $this->nightclub = $nightclub;
  }
  
  public function getNightclub()
  {
    return $this->nightclub;
  }
  
  public function setNightclubException($nightclubException)
  {
    $this->nightclubException = $nightclubException;
  }
  
  public function getNightclubException()
  {
    return $this->nightclubException;
  }
  
  public function setPrivateBeach($privateBeach)
  {
    $this->privateBeach = $privateBeach;
  }
  
  public function getPrivateBeach()
  {
    return $this->privateBeach;
  }
  
  public function setPrivateBeachException($privateBeachException)
  {
    $this->privateBeachException = $privateBeachException;
  }
  
  public function getPrivateBeachException()
  {
    return $this->privateBeachException;
  }
  
  public function setScuba($scuba)
  {
    $this->scuba = $scuba;
  }
  
  public function getScuba()
  {
    return $this->scuba;
  }
  
  public function setScubaException($scubaException)
  {
    $this->scubaException = $scubaException;
  }
  
  public function getScubaException()
  {
    return $this->scubaException;
  }
  
  public function setSnorkeling($snorkeling)
  {
    $this->snorkeling = $snorkeling;
  }
  
  public function getSnorkeling()
  {
    return $this->snorkeling;
  }
  
  public function setSnorkelingException($snorkelingException)
  {
    $this->snorkelingException = $snorkelingException;
  }
  
  public function getSnorkelingException()
  {
    return $this->snorkelingException;
  }
  
  public function setTennis($tennis)
  {
    $this->tennis = $tennis;
  }
  
  public function getTennis()
  {
    return $this->tennis;
  }
  
  public function setTennisException($tennisException)
  {
    $this->tennisException = $tennisException;
  }
  
  public function getTennisException()
  {
    return $this->tennisException;
  }
  
  public function setWaterSkiing($waterSkiing)
  {
    $this->waterSkiing = $waterSkiing;
  }
  
  public function getWaterSkiing()
  {
    return $this->waterSkiing;
  }
  
  public function setWaterSkiingException($waterSkiingException)
  {
    $this->waterSkiingException = $waterSkiingException;
  }
  
  public function getWaterSkiingException()
  {
    return $this->waterSkiingException;
  }
  
  public function setWatercraftRental($watercraftRental)
  {
    $this->watercraftRental = $watercraftRental;
  }
  
  public function getWatercraftRental()
  {
    return $this->watercraftRental;
  }
  
  public function setWatercraftRentalException($watercraftRentalException)
  {
    $this->watercraftRentalException = $watercraftRentalException;
  }
  
  public function getWatercraftRentalException()
  {
    return $this->watercraftRentalException;
  }
}


class_alias(Activities::class, 'Google_Service_MyBusinessLodging_Activities');
