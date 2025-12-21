<?php


namespace Google\Service\MyBusinessLodging;

class FoodAndDrink extends \Google\Model
{
  
  public const BAR_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BAR_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BAR_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BAR_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const BREAKFAST_AVAILABLE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BREAKFAST_AVAILABLE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BREAKFAST_AVAILABLE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BREAKFAST_AVAILABLE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const BREAKFAST_BUFFET_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BREAKFAST_BUFFET_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BREAKFAST_BUFFET_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BREAKFAST_BUFFET_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const BUFFET_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BUFFET_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BUFFET_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BUFFET_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const DINNER_BUFFET_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const DINNER_BUFFET_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const DINNER_BUFFET_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const DINNER_BUFFET_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const FREE_BREAKFAST_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const FREE_BREAKFAST_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const FREE_BREAKFAST_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const FREE_BREAKFAST_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const RESTAURANT_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const RESTAURANT_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const RESTAURANT_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const RESTAURANT_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const RESTAURANTS_COUNT_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const RESTAURANTS_COUNT_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const RESTAURANTS_COUNT_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const RESTAURANTS_COUNT_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const ROOM_SERVICE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const ROOM_SERVICE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const ROOM_SERVICE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const ROOM_SERVICE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const TABLE_SERVICE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const TABLE_SERVICE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const TABLE_SERVICE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const TABLE_SERVICE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const TWENTY_FOUR_HOUR_ROOM_SERVICE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const TWENTY_FOUR_HOUR_ROOM_SERVICE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const TWENTY_FOUR_HOUR_ROOM_SERVICE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const TWENTY_FOUR_HOUR_ROOM_SERVICE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const VENDING_MACHINE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const VENDING_MACHINE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const VENDING_MACHINE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const VENDING_MACHINE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $bar;
  
  public $barException;
  
  public $breakfastAvailable;
  
  public $breakfastAvailableException;
  
  public $breakfastBuffet;
  
  public $breakfastBuffetException;
  
  public $buffet;
  
  public $buffetException;
  
  public $dinnerBuffet;
  
  public $dinnerBuffetException;
  
  public $freeBreakfast;
  
  public $freeBreakfastException;
  
  public $restaurant;
  
  public $restaurantException;
  
  public $restaurantsCount;
  
  public $restaurantsCountException;
  
  public $roomService;
  
  public $roomServiceException;
  
  public $tableService;
  
  public $tableServiceException;
  
  public $twentyFourHourRoomService;
  
  public $twentyFourHourRoomServiceException;
  
  public $vendingMachine;
  
  public $vendingMachineException;

  
  public function setBar($bar)
  {
    $this->bar = $bar;
  }
  
  public function getBar()
  {
    return $this->bar;
  }
  
  public function setBarException($barException)
  {
    $this->barException = $barException;
  }
  
  public function getBarException()
  {
    return $this->barException;
  }
  
  public function setBreakfastAvailable($breakfastAvailable)
  {
    $this->breakfastAvailable = $breakfastAvailable;
  }
  
  public function getBreakfastAvailable()
  {
    return $this->breakfastAvailable;
  }
  
  public function setBreakfastAvailableException($breakfastAvailableException)
  {
    $this->breakfastAvailableException = $breakfastAvailableException;
  }
  
  public function getBreakfastAvailableException()
  {
    return $this->breakfastAvailableException;
  }
  
  public function setBreakfastBuffet($breakfastBuffet)
  {
    $this->breakfastBuffet = $breakfastBuffet;
  }
  
  public function getBreakfastBuffet()
  {
    return $this->breakfastBuffet;
  }
  
  public function setBreakfastBuffetException($breakfastBuffetException)
  {
    $this->breakfastBuffetException = $breakfastBuffetException;
  }
  
  public function getBreakfastBuffetException()
  {
    return $this->breakfastBuffetException;
  }
  
  public function setBuffet($buffet)
  {
    $this->buffet = $buffet;
  }
  
  public function getBuffet()
  {
    return $this->buffet;
  }
  
  public function setBuffetException($buffetException)
  {
    $this->buffetException = $buffetException;
  }
  
  public function getBuffetException()
  {
    return $this->buffetException;
  }
  
  public function setDinnerBuffet($dinnerBuffet)
  {
    $this->dinnerBuffet = $dinnerBuffet;
  }
  
  public function getDinnerBuffet()
  {
    return $this->dinnerBuffet;
  }
  
  public function setDinnerBuffetException($dinnerBuffetException)
  {
    $this->dinnerBuffetException = $dinnerBuffetException;
  }
  
  public function getDinnerBuffetException()
  {
    return $this->dinnerBuffetException;
  }
  
  public function setFreeBreakfast($freeBreakfast)
  {
    $this->freeBreakfast = $freeBreakfast;
  }
  
  public function getFreeBreakfast()
  {
    return $this->freeBreakfast;
  }
  
  public function setFreeBreakfastException($freeBreakfastException)
  {
    $this->freeBreakfastException = $freeBreakfastException;
  }
  
  public function getFreeBreakfastException()
  {
    return $this->freeBreakfastException;
  }
  
  public function setRestaurant($restaurant)
  {
    $this->restaurant = $restaurant;
  }
  
  public function getRestaurant()
  {
    return $this->restaurant;
  }
  
  public function setRestaurantException($restaurantException)
  {
    $this->restaurantException = $restaurantException;
  }
  
  public function getRestaurantException()
  {
    return $this->restaurantException;
  }
  
  public function setRestaurantsCount($restaurantsCount)
  {
    $this->restaurantsCount = $restaurantsCount;
  }
  
  public function getRestaurantsCount()
  {
    return $this->restaurantsCount;
  }
  
  public function setRestaurantsCountException($restaurantsCountException)
  {
    $this->restaurantsCountException = $restaurantsCountException;
  }
  
  public function getRestaurantsCountException()
  {
    return $this->restaurantsCountException;
  }
  
  public function setRoomService($roomService)
  {
    $this->roomService = $roomService;
  }
  
  public function getRoomService()
  {
    return $this->roomService;
  }
  
  public function setRoomServiceException($roomServiceException)
  {
    $this->roomServiceException = $roomServiceException;
  }
  
  public function getRoomServiceException()
  {
    return $this->roomServiceException;
  }
  
  public function setTableService($tableService)
  {
    $this->tableService = $tableService;
  }
  
  public function getTableService()
  {
    return $this->tableService;
  }
  
  public function setTableServiceException($tableServiceException)
  {
    $this->tableServiceException = $tableServiceException;
  }
  
  public function getTableServiceException()
  {
    return $this->tableServiceException;
  }
  
  public function setTwentyFourHourRoomService($twentyFourHourRoomService)
  {
    $this->twentyFourHourRoomService = $twentyFourHourRoomService;
  }
  
  public function getTwentyFourHourRoomService()
  {
    return $this->twentyFourHourRoomService;
  }
  
  public function setTwentyFourHourRoomServiceException($twentyFourHourRoomServiceException)
  {
    $this->twentyFourHourRoomServiceException = $twentyFourHourRoomServiceException;
  }
  
  public function getTwentyFourHourRoomServiceException()
  {
    return $this->twentyFourHourRoomServiceException;
  }
  
  public function setVendingMachine($vendingMachine)
  {
    $this->vendingMachine = $vendingMachine;
  }
  
  public function getVendingMachine()
  {
    return $this->vendingMachine;
  }
  
  public function setVendingMachineException($vendingMachineException)
  {
    $this->vendingMachineException = $vendingMachineException;
  }
  
  public function getVendingMachineException()
  {
    return $this->vendingMachineException;
  }
}


class_alias(FoodAndDrink::class, 'Google_Service_MyBusinessLodging_FoodAndDrink');
