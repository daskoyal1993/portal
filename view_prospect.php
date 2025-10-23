<?php 


  $dat_id=$_REQUEST['dat_id'];
  $dat_type=$_REQUEST['dat_type'];
  $crm_username = $apiUser; 
  $crm_password = $apiPass;
  $dat_type = "emailAddress";
  $dat_id = "test@test.com";
  $todayDate = date('m/d/Y');
    if(($dat_type ==='emailAddress')||($dat_type ==='phoneNumber'))
    {
      $curlurl= 'https://api.konnektive.com/order/query/?loginId='.$crm_username.'&password='.$crm_password.'&'.$dat_type.'='.$dat_id.'&startDate=01/01/2021&endDate='.$todayDate;
    }
    else if(($dat_type==='orderId') || ($dat_type ==='customerId') )
    { 
      $curlurl= 'https://api.konnektive.com/order/query/?loginId='.$crm_username.'&password='.$crm_password.'&'.$dat_type.'='.$dat_id;
    }
    if (empty($curlurl)) 
    {
      echo "Please choose a valid type of data format";
    }
    else
    {
      $curl = curl_init();
      curl_setopt_array($curl, array(

        CURLOPT_URL => $curlurl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
      ));

      $response = curl_exec($curl);
      $response = json_decode($response, true);
      curl_close($curl);
      //return $response;
      //print_r ($response);
      echo json_encode($response);
      //echo json_decode($response);
    }
