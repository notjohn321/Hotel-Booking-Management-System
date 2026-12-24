<?php
    //This function is used to connect to the database, it returns the database object.
    function connectToDB()
    {
        //gets the absolute path of the db
        $databasePath = __DIR__ . "/SMDatabase.db";
    
        //connects to db
        $db = new SQLite3($databasePath);

        if(!$db)
        {
            echo "Failed".$db->lastErrorMsg();
        }

        return $db;

    }
    
    //This function is used in register.php, its used to add a new user to the database.
    function addUser($username, $password)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "INSERT INTO GuestAccount(guestAccount_Username, guestAccount_Password) VALUES (:username, :password);");
        $stmt->bindValue(param: ":username", value: $username, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":password", value: $password, type: SQLITE3_TEXT);

        if($stmt->execute())
        {
            $db->close();

            return true;
        }
        else
        {
            $db->close();

            echo "Statement could not execute.";
            return false;
        }
    }

    //Adds a user, Admin specific since they can set if the new account is admin or not.
    function addUserAdmin($username, $password, $isAdmin)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "INSERT INTO GuestAccount(guestAccount_Username, guestAccount_Password, guestAccount_IsAdmin) VALUES (:username, :password, :isAdmin);");
        $stmt->bindValue(param: ":username", value: $username, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":password", value: $password, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":isAdmin", value: $isAdmin, type: SQLITE3_TEXT);

        if($stmt->execute())
        {
            $db->close();
            return;
        }
        else
        {
            $db->close();
            echo 'Failed to add user.';
            return;
        }
    }

    //Checks if a user exists with that username.
    function doesUserExist($username)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT Count(*) AS userCount FROM GuestAccount WHERE guestAccount_Username = :username;");
        $stmt->bindValue(param: ":username", value: $username, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        return $row['userCount'] > 0;
    }

    //This function is used in login.php to check if a user should get logged in.
    function confirmUserDetails($username, $password)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT guestAccount_Username FROM GuestAccount WHERE guestAccount_Username = :username AND guestAccount_Password = :password;");
        $stmt->bindValue(param: ":username", value: $username, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":password", value: $password, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        //If the row is not empty, it means the user exists and the details are correct.
        return !empty($row);
    }

    //Deletes a given room type.
    function deleteRoomType($ROOM_TYPE_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "DELETE FROM RoomType WHERE ROOM_TYPE_ID = :roomTypeID;");
        $stmt->bindValue(param: ":roomTypeID", value: $ROOM_TYPE_ID, type: SQLITE3_TEXT);

        $stmt->execute();
        $db->close();

        return;
    }

    //Sets a room type to be archived.
    function archiveRoomType($ROOM_TYPE_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "UPDATE RoomType SET roomType_IsArchived = True WHERE ROOM_TYPE_ID = :roomTypeID;");
        $stmt->bindValue(param: ":roomTypeID", value: $ROOM_TYPE_ID, type: SQLITE3_TEXT);

        $stmt->execute();

        $db->close();

        return;
    }

    //Deletes a given booking.
    function deleteBooking($BOOKING_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "DELETE FROM Booking WHERE BOOKING_ID = :bookingID;");
        $stmt->bindValue(param: ":bookingID", value: $BOOKING_ID, type: SQLITE3_TEXT);

        $stmt->execute();

        $db->close();

        return;
    }

    //Deletes a given hotel.
    function deleteHotel($HOTEL_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "DELETE FROM Hotel WHERE HOTEL_ID = :hotelID;");
        $stmt->bindValue(param: ":hotelID", value: $HOTEL_ID, type: SQLITE3_TEXT);

        $stmt->execute();

        $db->close();

        return;
    }

    //Deletes a given room.
    function deleteRoom($ROOM_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "DELETE FROM Room WHERE ROOM_ID = :roomID;");
        $stmt->bindValue(param: ":roomID", value: $ROOM_ID, type: SQLITE3_TEXT);

        $stmt->execute();

        $db->close();

        return;
    }

    //Deletes a given user's guest profile.
    function deleteGuestProfile($GUEST_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "DELETE FROM Guest WHERE GUEST_ID = :guestID;");
        $stmt->bindValue(param: ":guestID", value: $GUEST_ID, type: SQLITE3_TEXT);

        $stmt->execute();

        $db->close();

        return;
    }

    //This function sets the guestAccount_IsDeleted flag in GuestAccount to true.
    function softDeleteUser($username)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "UPDATE GuestAccount SET guestAccount_IsDeleted = True WHERE guestAccount_Username = :username;");
        $stmt->bindValue(param: ":username", value: $username, type: SQLITE3_TEXT);

        if($stmt->execute())
        {
            $db->close();

            return true;
        }
        else
        {
            $db->close();

            echo "Statement could not execute.";
            return false;
        }
    }

    //Permanently deletes a user from the DB.
    function permaDeleteUser($username)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "DELETE FROM GuestAccount WHERE guestAccount_Username = :username;");
        $stmt->bindValue(param: ":username", value: $username, type: SQLITE3_TEXT);

        $stmt->execute();
        $db->close();

        return;
    }

    //This function sets the guestAccount_IsDeleted flag in GuestAccount to false.
    function restoreUser($username)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "UPDATE GuestAccount SET guestAccount_IsDeleted = False WHERE guestAccount_Username = :username;");
        $stmt->bindValue(param: ":username", value: $username, type: SQLITE3_TEXT);

        if($stmt->execute())
        {
            $db->close();

            return true;
        }
        else
        {
            $db->close();

            echo "Statement could not execute.";
            return false;
        }
    }

    //This function is used to create a guest profile for a given user.
    function addGuestProfile($firstName, $middleName, $lastName, $telNo, $addressLineOne, $addressLineTwo, $city, $postCode, $username)
    {
        //Fetch address ID after creating a new address.
        $ADDRESS_ID = addAddress($addressLineOne, $addressLineTwo, $city, $postCode);

        //Fetch the users Account ID.
        $GUEST_ACCOUNT_ID = getAccountID($username);

        $db = connectToDB();

        //Create new guest profile
        $stmt = $db->prepare(query: "INSERT INTO Guest(guest_FirstName, guest_MiddleName, guest_LastName, guest_TelNo, GUEST_ACCOUNT_ID, ADDRESS_ID)
                                     VALUES(:firstName, :middleName, :lastName, :telNo, :accountID, :addressID);"); 
        
        $stmt->bindValue(param: ":firstName", value: $firstName, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":middleName", value: $middleName, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":lastName", value: $lastName, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":telNo", value: $telNo, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":accountID", value: $GUEST_ACCOUNT_ID, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":addressID", value: $ADDRESS_ID, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $guestID = $db->lastInsertRowID();

        $db->close();

        //Returns the guest ID of that newly created guest profile
        return $guestID;
        

    }

    //This function adds an address to the database.
    function addAddress($addressLineOne, $addressLineTwo, $addressCity, $addressPostCode)
    {
        $db = connectToDB();

        //Create new address
        $stmt = $db->prepare(query: "INSERT INTO Address(address_LineOne, address_LineTwo, address_City, address_PostCode)
                                      VALUES(:lineOne, :lineTwo, :city, :postCode);");

        $stmt->bindValue(param: ":lineOne", value: $addressLineOne, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":lineTwo", value: $addressLineTwo, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":city", value: $addressCity, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":postCode", value: $addressPostCode, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        
        $addressID = $db->lastInsertRowID();

        $db->close();

        //Returns the address ID of that newly created address
        return $addressID;

    }

    //This function adds a hotel to the database.
    function addHotel($hotelName, $hotelTelNo, $addressLineOne, $addressLineTwo, $city, $postCode)
    {
        $ADDRESS_ID = addAddress($addressLineOne, $addressLineTwo, $city, $postCode);

        $db = connectToDB();

        $stmt = $db->prepare(query:"INSERT INTO Hotel(hotel_Name, hotel_TelNo, ADDRESS_ID) VALUES (:hotelName, :hotelTelNo, :addressID);");
        $stmt->bindValue(param: ":hotelName", value: $hotelName, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":hotelTelNo", value: $hotelTelNo, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":addressID", value: $ADDRESS_ID, type: SQLITE3_TEXT);

        $stmt->execute();

        $db->close();

        return;

    }

    //This function adds a booking to the database.
    function addBooking($startDate, $endDate, $guestQTY, $guestID, $guestAccountID, $roomID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "INSERT INTO Booking(booking_StartDate, booking_EndDate, booking_NumOfGuests, GUEST_ID, GUEST_ACCOUNT_ID, ROOM_ID)
                                     VALUES(:startDate, :endDate, :guestQTY, :guestID, :guestAccountID, :roomID);");
        
        $stmt->bindValue(param: ":startDate", value: $startDate, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":endDate", value: $endDate, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":guestQTY", value: $guestQTY, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":guestID", value: $guestID, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":guestAccountID", value: $guestAccountID, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":roomID", value: $roomID, type: SQLITE3_TEXT);

        $stmt->execute();

        $db->close();

        return;
    }

    //This function adds a room type to the database.
    function addRoomType($description)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "INSERT INTO RoomType(roomType_Desc) VALUES(:description);");
        $stmt->bindValue(param: ":description", value: $description, type: SQLITE3_TEXT);

        if($stmt->execute())
        {
            $db->close();
        }
        else
        {
            echo 'error';
            $db->close();
        }

        return;
    }

    //This function adds a room to the database.
    function addRoom($ROOM_TYPE_ID, $HOTEL_ID, $beds, $maxGuests, $cost)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "INSERT INTO Room(ROOM_TYPE_ID, HOTEL_ID, room_Beds, room_MaxGuests, room_PricePerNightInPence) VALUES(:roomTypeID, :hotelID, :beds, :maxGuests, :cost);");
        $stmt->bindValue(param: ":roomTypeID", value: $ROOM_TYPE_ID, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":hotelID", value: $HOTEL_ID, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":beds", value: $beds, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":maxGuests", value: $maxGuests, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":cost", value: $cost, type: SQLITE3_TEXT);

        if($stmt->execute())
        {
            $db->close();
        }
        else
        {
            echo 'error';
            $db->close();
        }

        return;
    }

    //This function updates a given address.
    function updateAddress($ADDRESS_ID, $addressLineOne, $addressLineTwo, $addressCity, $addressPostCode)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "UPDATE Address
                                     SET 
                                     address_LineOne = :lineOne,
                                     address_LineTwo = :lineTwo,
                                     address_City = :city,
                                     address_PostCode = :postCode
                                     WHERE ADDRESS_ID = :addressID;");

        $stmt->bindValue(param: ":lineOne", value: $addressLineOne, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":lineTwo", value: $addressLineTwo, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":city", value: $addressCity, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":postCode", value: $addressPostCode, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":addressID", value: $ADDRESS_ID, type: SQLITE3_TEXT);

        $result = $stmt->execute();

        $db->close();

        return;
    }

    //This function updates a given user's guest profile's details.
    function updateGuestDetails($GUEST_ID, $firstName, $middleName, $lastName, $telNo)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "UPDATE Guest
                                     SET 
                                     guest_FirstName = :firstName,
                                     guest_MiddleName = :middleName,
                                     guest_LastName = :lastName,
                                     guest_TelNo = :telNo
                                     WHERE GUEST_ID = :guestID;");

        $stmt->bindValue(param: ":firstName", value: $firstName, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":middleName", value: $middleName, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":lastName", value: $lastName, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":telNo", value: $telNo, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":guestID", value: $GUEST_ID, type: SQLITE3_TEXT);

        $result = $stmt->execute();

        $db->close();

        return;
    }

    //This function updates a guest profile and changes its linked account.
    function updateGuestDetailsWithID($GUEST_ACCOUNT_ID, $GUEST_ID, $firstName, $middleName, $lastName, $telNo)
    {
        updateGuestDetails($GUEST_ID, $firstName, $middleName, $lastName, $telNo);

        $db = connectToDB();

        $stmt = $db->prepare(query: "UPDATE Guest
                                     SET 
                                     GUEST_ACCOUNT_ID = :guestAccountID
                                     WHERE GUEST_ID = :guestID;");

        $stmt->bindValue(param: ":guestAccountID", value: $GUEST_ACCOUNT_ID, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":guestID", value: $GUEST_ID, type: SQLITE3_TEXT);

        $result = $stmt->execute();

        $db->close();

        return;
    }

    //This function updates a room's details.
    function updateRoom($roomID, $roomTypeID, $hotelID, $maxGuests, $beds, $pricePerNight)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "UPDATE Room
                                     SET 
                                     ROOM_TYPE_ID = :roomTypeID,
                                     HOTEL_ID = :hotelID,
                                     room_MaxGuests = :maxGuests,
                                     room_Beds = :beds,
                                     room_PricePerNightInPence = :pricePerNight
                                     WHERE ROOM_ID = :roomID;");

        $stmt->bindValue(param: ":roomTypeID", value: $roomTypeID, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":hotelID", value: $hotelID, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":maxGuests", value: $maxGuests, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":beds", value: $beds, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":pricePerNight", value: $pricePerNight, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":roomID", value: $roomID, type: SQLITE3_TEXT);

        $result = $stmt->execute();

        $db->close();

        return;
    }

    //This function updates a room type's details.
    function updateRoomType($roomTypeID, $roomTypeDesc, $roomTypeIsArchived)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "UPDATE RoomType
                                     SET 
                                     roomType_Desc = :desc,
                                     roomType_IsArchived = :isArchived
                                     WHERE ROOM_TYPE_ID = :roomTypeID;");

        $stmt->bindValue(param: ":desc", value: $roomTypeDesc, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":isArchived", value: $roomTypeIsArchived, type: SQLITE3_INTEGER);
        $stmt->bindValue(param: ":roomTypeID", value: $roomTypeID, type: SQLITE3_TEXT);

        $result = $stmt->execute();

        $db->close();

        return;
    }

    //This function updates a guest account's details.
    function updateGuestAccount($guestAccountID, $username, $password, $isAdmin, $isDeleted)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "UPDATE GuestAccount
                                     SET 
                                     guestAccount_Username = :username,
                                     guestAccount_Password = :password,
                                     guestAccount_IsAdmin = :isAdmin,
                                     guestAccount_IsDeleted = :isDeleted
                                     WHERE GUEST_ACCOUNT_ID = :guestAccountID;");

        $stmt->bindValue(param: ":username", value: $username, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":password", value: $password, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":isAdmin", value: $isAdmin, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":isDeleted", value: $isDeleted, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":guestAccountID", value: $guestAccountID, type: SQLITE3_TEXT);

        $result = $stmt->execute();

        $db->close();

        return;
    }

    //This function updates a hotel's details.
    function updateHotel($hotelID, $hotelName, $hotelTelNo)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "UPDATE Hotel
                                     SET 
                                     hotel_Name = :name,
                                     hotel_TelNo = :telNo
                                     WHERE HOTEL_ID = :hotelID;");

        $stmt->bindValue(param: ":name", value: $hotelName, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":telNo", value: $hotelTelNo, type: SQLITE3_TEXT);
        $stmt->bindValue(param: "hotelID", value: $hotelID, type: SQLITE3_TEXT);


        $result = $stmt->execute();

        $db->close();

        return;
    }

    //This function updates a booking's details.
    function updateBooking($bookingID, $startDate, $endDate, $guestQTY, $guestID, $guestAccountID, $roomID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "UPDATE Booking
                                     SET 
                                     booking_StartDate = :startDate,
                                     booking_EndDate = :endDate,
                                     booking_NumOfGuests = :guestQTY,
                                     GUEST_ID = :guestID,
                                     GUEST_ACCOUNT_ID = :guestAccountID,
                                     ROOM_ID = :roomID
                                     WHERE BOOKING_ID = :bookingID;");

        $stmt->bindValue(param: ":startDate", value: $startDate, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":endDate", value: $endDate, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":guestQTY", value: $guestQTY, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":guestID", value: $guestID, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":guestAccountID", value: $guestAccountID, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":roomID", value: $roomID, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":bookingID", value: $bookingID, type: SQLITE3_TEXT);


        $result = $stmt->execute();

        $db->close();

        return;
    }

    //This function takes in a username and returns its Guest Account ID.
    function getAccountID($username)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT GUEST_ACCOUNT_ID FROM GuestAccount WHERE guestAccount_Username = :username");

        $stmt->bindValue(param: ":username", value: $username,type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        return $row['GUEST_ACCOUNT_ID'];
    }

    //This function takes in a Guest Account ID and returns a username.
    function getAccountUsername($guestAccountID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT guestAccount_Username FROM GuestAccount WHERE GUEST_ACCOUNT_ID = :guestAccountID;");
        $stmt->bindValue(param: ":guestAccountID", value: $guestAccountID, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        return $row['guestAccount_Username'];
    }

    //This function returns all from a given address.
    function getAddressDetails($ADDRESS_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT * FROM Address WHERE ADDRESS_ID = :addressID;");
        $stmt->bindValue(param: ":addressID", value: $ADDRESS_ID, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        return $row;
    }

    //This function returns all booking details for a given ID.
    function getBookingDetails($BOOKING_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT * FROM Booking WHERE BOOKING_ID = :bookingID;");
        $stmt->bindValue(param: ":bookingID", value: $BOOKING_ID, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        return $row;
    }
    
    //This function returns all the room details for a given ID.
    function getRoomDetails($ROOM_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT * FROM Room WHERE ROOM_ID = :roomID;");
        $stmt->bindValue(param: ":roomID", value: $ROOM_ID, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();
        
        return $row;
    }

    //This function gets a room type's description via its ID.
    function getRoomTypeDescription($ROOM_TYPE_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT roomType_Desc FROM RoomType WHERE ROOM_TYPE_ID = :roomTypeID;");
        $stmt->bindValue(param: ":roomTypeID", value: $ROOM_TYPE_ID, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();
        
        return $row['roomType_Desc'];

    }

    //This function gets all of the room type's details via its ID.
    function getRoomTypeDetails($ROOM_TYPE_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT * FROM RoomType WHERE ROOM_TYPE_ID = :roomTypeID;");
        $stmt->bindValue(param: ":roomTypeID", value: $ROOM_TYPE_ID, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();
        
        return $row;
    }

    //This function takes in a HOTEL_ID and returns that hotel's details
    function getHotelDetails($HOTEL_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT * FROM Hotel WHERE HOTEL_ID = :hotelID;");
        $stmt->bindValue(param: ":hotelID", value: $HOTEL_ID, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        return $row;
    }

    //This function takes in a GUEST_ID and returns that guest's details
    function getGuestDetails($GUEST_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT * FROM Guest WHERE GUEST_ID = :guestID;");
        $stmt->bindValue(param: ":guestID", value: $GUEST_ID, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        return $row;
    }

    //This function returns all the details of a guest's account.
    function getAccountDetails($GUEST_ACCOUNT_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT * FROM GuestAccount WHERE GUEST_ACCOUNT_ID = :guestAccountID;");
        $stmt->bindValue(param: ":guestAccountID", value: $GUEST_ACCOUNT_ID, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        return $row;
    }

    //This function returns a room's Hotel.
    function getHotelFromRoomID($ROOM_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT h.HOTEL_ID, h.hotel_Name FROM Room r INNER JOIN Hotel h ON (r.HOTEL_ID = h.HOTEL_ID) WHERE r.ROOM_ID = :roomID;");
        $stmt->bindValue(param: ":roomID", value: $ROOM_ID, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        return $row;
    }

    //This function is used to check if a given user is an admin.
    function checkIfAdmin($username)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT guestAccount_IsAdmin FROM GuestAccount WHERE guestAccount_Username = :username;");
        $stmt->bindValue(param: ":username", value: $username, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        return $row['guestAccount_IsAdmin'] === 1;
    }

    //This function is used to check if a given user has the deleted flag active.
    function checkIfDeleted($username)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT guestAccount_IsDeleted FROM GuestAccount WHERE guestAccount_Username = :username;");
        $stmt->bindValue(param: ":username", value: $username, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        return $row['guestAccount_IsDeleted'] === 1;
    }

    //This function takes a date and checks if there are any bookings at that date.
    //ROOM AVAILABLE = 1
    function checkRoomAvailability($startDate, $endDate, $roomID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT EXISTS (
                                     SELECT 1
                                     FROM Booking
                                     WHERE ROOM_ID = :roomID
                                       AND booking_StartDate <= :endDate
                                       AND booking_EndDate >= :startDate
                                    ) AS HasConflict;");

        $stmt->bindValue(param: ":roomID", value: $roomID, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":endDate", value: $endDate, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":startDate", value: $startDate, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        return (bool) !($row['HasConflict']);
    }

    //This function checks if a room is availiable, but ignores its own ID as to allow dates
    //To be changed when updating.
    //ROOM AVAILABLE = 1
    function checkRoomAvailabilityWhenUpdating($startDate, $endDate, $roomID, $BOOKING_ID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT EXISTS (
                                     SELECT 1
                                     FROM Booking
                                     WHERE ROOM_ID = :roomID
                                       AND booking_StartDate <= :endDate
                                       AND booking_EndDate >= :startDate
                                       AND BOOKING_ID != :bookingID
                                    ) AS HasConflict;");

        $stmt->bindValue(param: ":roomID", value: $roomID, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":endDate", value: $endDate, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":startDate", value: $startDate, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":bookingID", value: $BOOKING_ID, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        return (bool) !($row['HasConflict']);
    }

    //This function checks if a given guest quantity exceeds the rooms maximum occupancy.
    //QTY VALID = 1
    function checkGuestQtyValid($guestQTY, $roomID)
    {
        $db = connectToDB();

        $stmt = $db->prepare(query: "SELECT EXISTS(
	                                    SELECT 1
	                                    FROM Room 
	                                    WHERE ROOM_ID = :roomID
	                                    AND :guestQTY > room_MaxGuests
	                                    ) AS GuestAmountExceeded;");
        
        $stmt->bindValue(param: ":roomID", value: $roomID, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":guestQTY", value: $guestQTY, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        $db->close();

        return (bool) !($row['GuestAmountExceeded']);
    }

    //Dropdown containing all non-admin accounts.
    function dropdownGuestAccounts()
    {
        $db = connectToDB();

        $selectQuery = "SELECT GUEST_ACCOUNT_ID AS 'Guest Account ID',
                        guestAccount_Username AS 'Username'
                        FROM GuestAccount
                        WHERE guestAccount_IsAdmin = '0';";

        $stmt = $db->prepare(query: $selectQuery);

        $result = $stmt->execute();
        
        echo '<select class="form-dropdown" name="guestAccounts">';
        echo '<option value="-1">Guest Accounts</option>';

        while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
        {
            $guestAccountID = $row['Guest Account ID'];
            $username = $row['Username'];

            echo '<option value="' . $guestAccountID . '">' . $username . '</option>';
        }

        echo '</select>';

        $db->close();
    }

    //Dropdown containing all non admin accounts, with an account selected via its ID.
    function dropdownGuestAccountsSelected($guestAccountIDSelected)
    {
        $db = connectToDB();

        $selectQuery = "SELECT GUEST_ACCOUNT_ID AS 'Guest Account ID',
                        guestAccount_Username AS 'Username'
                        FROM GuestAccount
                        WHERE guestAccount_IsAdmin = '0';";

        $stmt = $db->prepare(query: $selectQuery);

        $result = $stmt->execute();
        
        echo '<select class="form-dropdown" name="guestAccounts">';
        echo '<option value="-1">Guest Accounts</option>';

        while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
        {
            $guestAccountID = $row['Guest Account ID'];
            $username = $row['Username'];

            if($guestAccountID == $guestAccountIDSelected)
            {
                echo '<option value="' . $guestAccountID . '" selected>' . $username . '</option>';
            }
            else
            {
                echo '<option value="' . $guestAccountID . '">' . $username . '</option>';
            }
        }

        echo '</select>';

        $db->close();
    }

    //A dropdown showing all of the guest profiles for a given account.
    function dropdownGuestProfiles($username)
    {
        $db = connectToDB();

        $selectQuery = "SELECT g.guest_FirstName||' '||coalesce(g.guest_MiddleName||' ','')||g.guest_LastName AS 'Guest Name',
                        g.GUEST_ID AS 'Guest ID'
                        FROM Guest g
                        INNER JOIN GuestAccount ga ON (ga.GUEST_ACCOUNT_ID = g.GUEST_ACCOUNT_ID)
                        WHERE ga.guestAccount_Username = :username;";


        $stmt = $db->prepare(query: $selectQuery);
        $stmt->bindValue(param: ":username", value: $username, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        
        echo '<select class="form-dropdown" name="guestProfiles">';
        echo '<option value="-1">Guest Profiles</option>';

        while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
        {
            $guestName = $row['Guest Name'];
            $guestID = $row['Guest ID'];

            echo '<option value="' . $guestID . '">' . $guestName . '</option>';
        }

        echo '</select>';

        $db->close();

    }

    //A dropdown containing all of an accounts guest profiles, with one selected.
    function dropdownGuestProfilesSelected($username, $guestIDSelected)
    {
        $db = connectToDB();

        $selectQuery = "SELECT g.guest_FirstName||' '||coalesce(g.guest_MiddleName||' ','')||g.guest_LastName AS 'Guest Name',
                        g.GUEST_ID AS 'Guest ID'
                        FROM Guest g
                        INNER JOIN GuestAccount ga ON (ga.GUEST_ACCOUNT_ID = g.GUEST_ACCOUNT_ID)
                        WHERE ga.guestAccount_Username = :username;";


        $stmt = $db->prepare(query: $selectQuery);
        $stmt->bindValue(param: ":username", value: $username, type: SQLITE3_TEXT);

        $result = $stmt->execute();
        
        echo '<select class="form-dropdown" name="guestProfiles">';
        echo '<option value="-1">Guest Profiles</option>';

        while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
        {
            $guestName = $row['Guest Name'];
            $guestID = $row['Guest ID'];

            if($guestID == $guestIDSelected)
            {
                echo '<option value="' . $guestID . '" selected>' . $guestName . '</option>';
            }
            else
            {
                echo '<option value="' . $guestID . '">' . $guestName . '</option>';
            }
        }

        echo '</select>';

        $db->close();

    }

    //A dropdown containing all the room types.
    function dropdownRoomTypes()
    {
        $db = connectToDB();

        $selectQuery = "SELECT ROOM_TYPE_ID AS 'Room Type ID',
                        roomType_Desc AS 'Room Type Description'
                        FROM RoomType
                        WHERE roomType_IsArchived = '0';";

        $stmt = $db->prepare(query: $selectQuery);

        $result = $stmt->execute();
        
        echo '<select class="form-dropdown" name="roomTypes">';
        echo '<option value="-1">Room Types</option>';

        while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
        {
            $roomTypeID = $row['Room Type ID'];
            $roomTypeDesc = $row['Room Type Description'];

            echo '<option value="' . $roomTypeID . '">' . $roomTypeDesc . '</option>';
        }

        echo '</select>';

        $db->close();
    }

    //A dropdown with all the room types, including a selected one.
    function dropdownRoomTypesSelected($roomTypeIDSelected)
    {
        $db = connectToDB();

        $selectQuery = "SELECT ROOM_TYPE_ID AS 'Room Type ID',
                        roomType_Desc AS 'Room Type Description'
                        FROM RoomType
                        WHERE roomType_IsArchived = '0';";

        $stmt = $db->prepare(query: $selectQuery);

        $result = $stmt->execute();
        
        echo '<select class="form-dropdown" name="roomTypes">';
        echo '<option value="-1">Room Types</option>';

        while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
        {
            $roomTypeID = $row['Room Type ID'];
            $roomTypeDesc = $row['Room Type Description'];

            if($roomTypeIDSelected == $roomTypeID)
            {
                echo '<option value="' . $roomTypeID . '" selected>' . $roomTypeDesc . '</option>';
            }
            else
            {
                echo '<option value="' . $roomTypeID . '">' . $roomTypeDesc . '</option>';
            }
        }

        echo '</select>';

        $db->close();
    }

    //A dropdown with all the hotels available.
    function dropdownHotels()
    {
        $db = connectToDB();

        $selectQuery = "SELECT HOTEL_ID AS 'Hotel ID',
                        hotel_Name AS 'Hotel Name'
                        FROM Hotel;";

        $stmt = $db->prepare(query: $selectQuery);

        $result = $stmt->execute();
        
        echo '<select class="form-dropdown" name="hotels">';
        echo '<option value="-1">Hotels</option>';

        while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
        {
            $hotelID = $row['Hotel ID'];
            $hotelName = $row['Hotel Name'];

            echo '<option value="' . $hotelID . '">' . $hotelName . '</option>';
        }

        echo '</select>';

        $db->close();
    }

    //A dropdown with all hotels, including a selected one.
    function dropdownHotelsSelected($selectedHotelID)
    {
        $db = connectToDB();

        $selectQuery = "SELECT HOTEL_ID AS 'Hotel ID',
                        hotel_Name AS 'Hotel Name'
                        FROM Hotel;";

        $stmt = $db->prepare(query: $selectQuery);

        $result = $stmt->execute();
        
        echo '<select class="form-dropdown" name="hotels">';
        echo '<option value="-1">Hotels</option>';

        while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
        {
            $hotelID = $row['Hotel ID'];
            $hotelName = $row['Hotel Name'];

            if($hotelID == $selectedHotelID)
            {
                echo '<option value="' . $hotelID . '" selected>' . $hotelName . '</option>';
            }
            else
            {
                echo '<option value="' . $hotelID . '">' . $hotelName . '</option>';
            }
        }

        echo '</select>';

        $db->close();
    }

?>