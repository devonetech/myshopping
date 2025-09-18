openapi: 3.0.3
info:
  title: API Manual
  version: 2.0.1
  x-logo:
    url: 'images/logo/fp-logo.svg?v=2'
    href: './'

  description: |-
    # Introduction

    ##### API

    ForumPay allows merchants to interact with payment gateway platform programmatically via HTTP API. Service URL:

    _https://api.forumpay.com/pay/v2/_

    <br/>

    ##### Webhook / Instant Payment Notification (IPN)

    [Webhook Notifications](#tag/Payment-webhooks) URL can be set to notify the merchant when a payments status changes.

    -----------------------

    ## API Specification

    ###### Performing a call

    API calls are generated with a URL, followed by the endpoint URL and request data. Each API call requires:

    _pos_id_

    ###### For localization you can use the locale parameter:

    _locale_

    ###### To perform API call for a Sub-Merchant account, use the parameter:

    _user_

    -----------------------

    ###### Authentication

    API calls are authenticated using HTTP Basic access authentication. You can generate your API key in your [API Settings](userPaymentGateway.api_settings).

    -----------------------

    ###### Method and content type

    The API returns all results in JSON format. Request parameters are either query parameters (when method is GET) or **application/x-www-form-urlencoded** body parameters (when method is POST).

    -----------------------

    ###### Return values

    The API returns results in JSON format.

    -----------------------

    ###### Error handling

    On error there will be an _err_ element in the result. _err_ value will contain the error description. It can also contain _additional_ object with additional info about error.

    -----------------------

    ## Webhooks Specification

    Data is sent using JSON format in the HTTP message body.

    Webhook handler should not perform lengthy processing and should return as soon as possible. Connection timeout is set to 2 seconds.

    Webhook handler must respond with HTTP status code 200. Any other code is considered a failure.

    Your server URL:

    __You can setup your webhook notifications URL in your [API Settings](userPaymentGateway.api_settings#webhook_notifications).__

    -----------------------

    ###### IP addresses

    The full list of IP addresses that webhook notifications may come from: [https://api.forumpay.com/pay/ips/ips_webhooks.txt](https://api.forumpay.com/pay/ips/ips_webhooks.txt)

    -----------------------

    ###### Resending

    System will try to deliver a webhook notification up to 5 times or until a successful delivery occurs, whichever happens first.
    If first attempt fails, the second one is triggered after approximately 1 minute. The third one is delayed for 3 more minutes,
    fourth for 30 minutes and the last one for 3 hours.

    In the [webhook notifications](api.webhook_notifications) log it is possible to see details of all of the notifications, along with delivery attempts,
    reason for their failure, status code and response body (if available). By clicking "resend" button a manual delivery is attempted.
    Manual delivery does not affect the timing of automatic deliveries, it does however cancel any automatic delivery attempts if it completes successfully.
    Manual sending of notifications is always available.

    -----------------------

    ## Currencies supported

    The list of supported cryptocurrencies. This list can extend in the future.

    | Symbol | Name         | Decimal places | Token type | Remark | Status |
    | ------ | ------------ | -------------- | ---------- | ------ | ------ |
    | BTC | Bitcoin | 8 |  |  | OK |
    | ETH | Ethereum | 8 |  | `notices` received from /StartPayment/ should be displayed to your end user | OK |
    | LTC | Litecoin | 8 |  |  | OK |
    | BCH | Bitcoin Cash | 8 |  |  | OK |
    | USDT | Tether USD (ERC20) | 6 | ERC-20 | `notices` received from /StartPayment/ should be displayed to your end user | OK |
    | USDT_TRC20 | Tether USD (TRC20) | 6 | TRC-20 | `notices` received from /StartPayment/ should be displayed to your end user | OK |
    | USDT_POLYGON | Tether USD (POLYGON) | 6 | POLYGON | `notices` received from /StartPayment/ should be displayed to your end user | OK |
    | USDC | USD Coin (ERC20) | 6 | ERC-20 | `notices` received from /StartPayment/ should be displayed to your end user | OK |
    | USDC_POLYGON* | USD Coin (POLYGON) | 6 | POLYGON | `notices` received from /StartPayment/ should be displayed to your end user | OK |
    | USDCE_POLYGON* | USD Coin Bridged (POLYGON) | 6 | POLYGON | `notices` received from /StartPayment/ should be displayed to your end user | OK |
    | HOM | House of Mandela Token | 4 | ERC-20 | `notices` received from /StartPayment/ should be displayed to your end user | OK |
    | PROPT | ProperT | 4 | ERC-20 | `notices` received from /StartPayment/ should be displayed to your end user | OK |
    | PROPT_POLYGON | ProperT (POLYGON) | 4 | POLYGON | `notices` received from /StartPayment/ should be displayed to your end user | OK |
    | DASH | Dash | 8 |  |  | OK |
    | XRP | Ripple | 6 |  | `address` is in ADDRESS:DESTINATION_TAG format | OK |
    | TRX | Tron | 6 |  |  | OK |
    | POL | Pol | 6 |  | `notices` received from /StartPayment/ should be displayed to your end user | OK |

    \* In line with [announcement by Circle to support USDC on Polygon natively](https://www.circle.com/blog/what-you-need-to-know-native-usdc-on-polygon-pos), we have renamed existing currency `USDC_POLYGON` to `USDCE_POLYGON` (token smart contract address `0x2791bca1f2de4661ed88a30c99a7a9449aa84174`) and added a new `USDC_POLYGON` currency (token smart contract address `0x3c499c542cef5e3811e1192ce70d8cc03d5c3359`). Because we anticipate that end users will be making mistakes, we have made these two currencies interchangeable: every payment order that is started in one of these two currencies will accept payment transactions in either token, with a caveat that all transactions (if there is more than one) must be made with the same token. When this mechanism triggers merchant can see both the original and effective currency of each payment order in reports as well as in `CheckPayment` response. There is no change needed to be implemented by merchants to support this.

servers:
  - url: https://api.forumpay.com/pay/v2/
tags:
  - name: Test API
    description: |-
      Use _Test API_ endpoints to test your API credentials.
  - name: Payment API
    description: |-
      Use _Payment API_ endpoints to view, add and cancel payments as well as check if a payment was successful.
  - name: Fixed Payment Address API
    description: |-
      Use _Fixed Payment Address API_ endpoints to create fixed addresses for your customers. They can reuse those addresses and send multiple transactions to those. Once we recognize blockchain transaction to such address we will create payment or group multiple transactions into one payment if amount will be too small to create a payment. Minimum payment amount is variable and depends mostly on blockchain fee.
  - name: Subscriptions API (BETA)
    description: |-
      Use _Subscriptions API_ to manage Subscription Plans and Subscriptions.
      To start subscription payment just use [/StartPayment/](#tag/Payment-API/operation/startPayment) API endpoint with following rules; `invoice_amount` and `invoice_currency` parameters are not allowed as they are automatically set based on the selected subscription plan. Additionally use of `dynamic_pricing` is also not supported. When starting new subscription parameters `payer_email` and `subscription_plan_id` are required.
  - name: Buy API
    description: |-
      Use _Buy API_ endpoints to view, add and cancel buy orders as well as check if an order was successful.
  - name: Consumer KYC API
    description: |-
      Use _Consumer KYC API_ endpoints to request KYC check on your consumer. Consumer KYC is needed for higher amount payments in some countries (due to regulation limits).
  - name: Payer API
    description: |-
      Use _Payer API_ to save and check information about payers.
  - name: Payment webhooks
  - name: Wallet API
  - name: Sub-Merchant API
    description: |-
      Use _Sub-Merchant API_ endpoints to add, view and list users.
  - name: Sub-Merchant webhooks
  - name: Sub Accounts API
  - name: Address Score API (BETA)
  - name: Websites
    description: |-
      Use _Websites API_ to get websites.
  - name: Data Collection
    description: |-
      ###### Statistics tools

      The purpose of these tools is to collect statistical data about payments, which allows merchants to identify possible bottlenecks
      in the flow of the payment and to optimize the payment flow so that consumers are not confused by it.

      Basic data about payment progress is collected client-side using JavaScript and passed server-side through HTTP requests.

      Note that all functions reside in a separate namespace to avoid possible conflicts with existing JavaScript functions.
      Because of this all calls should be prefixed with __CryptoPaymentStats__.

      -----------------------

      ###### Installation Step 1: Including JS

      To start collecting statistical data about payments, a JavaScript file needs to be loaded by including this line on the payment site HTML:
      ```
      <script type="text/javascript" src="https://api.forumpay.com/pay/events/payment.js"></script>
      ```

      -----------------------

      ###### Installation Step 2: Setting authentication token

      To make sure that the statistical data is correctly tied to each payment, a token must be set using __setToken()__.

      ```
      <script type="text/javascript">
      CryptoPaymentStats.setToken(stats_token);
      </script>
      ```
      The token should be taken from the __StartPayment__ API call response (__stats_token__).

      Token must be set ideally before the first __on...()__ call is made. If the token is not set within 10 seconds of the first communication attempt, an error will be logged to console. However, the events will still be sent if the token is set later.

      ###### Function reference

      | Function                  | Explanation        |
      | ------------------------- | ------------------ |
      | setToken(token)           | Sets the authentication token which allows other function calls to send information to server. The token must be taken from __StartPayment__ API call response field __stats_token__. |
      | onAddressCopy()           | Should be called whenever payment target crypto address is copied to the clipboard by the consumer. |
      | onAmountCopy              | Should be called whenever payment amount is copied to the clipboard by the consumer. |
      | onQRCodeInit              | Should be called when consumer requests the QR code to be displayed to them (on click,...). |
      | onQRCodeLoad(success)     | Should be called when the QR code image is loaded (on load, on error). |
      | onQRAltCodeInit()         | Should be called when consumer requests the alternative QR code to be displayed to them (on click,...). |
      | onQRAltCodeLoad(success)  | Should be called when the alternative QR code image is loaded (on load, on error). |
      | beforeClose()             | Should be called before widget is closed by the consumer. If it is not possible to detect the closing event, call this function periodically (every few seconds) while the widget is still opened. |


      -----------------------

      ###### onAddressCopy

      This function should be called whenever JS detects that the crypto address was copied to clipboard.

      Example:
      ```
      <div oncopy="CryptoPaymentStats.onAddressCopy();">38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69</div>
      ```

      -----------------------

      ###### onAmountCopy

      This function should be called whenever JS detects that the amount of crypto was copied to clipboard.

      Example:
      ```
      <div oncopy="CryptoPaymentStats.onAmountCopy();">0.00701648 BTC</div>
      ```

      -----------------------

      ###### onQRCodeInit / onQRCodeLoad / onQRAltCodeInit / onQRAltCodeLoad

      These functions collect information about which QR code was displayed, how long the loading took and if it was successful.
      Note that __onQRCodeInit() / onQRAltCodeInit()__ function calls signal the intent of the user to see the appropriate QR code.
      In other words, it is possible to call __onQRCodeLoad()__ before __onQRCodeInit()__

      Example:
      ```
      <script>
      CryptoPaymentStats.onQRCodeInit();
      </script>

      <img id="qr" src="https://api.forumpay.com/pay/qr/?d=bitcoin%3A38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69%3Famount%3D0.00001"
      onload="CryptoPaymentStats.onQRCodeLoad(true);" onerror="CryptoPaymentStats.onQRCodeLoad(false);">
      <img id="qralt" src="https://api.forumpay.com/pay/qr/?d=bitcoin%3A38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
      onload="CryptoPaymentStats.onQRAltCodeLoad(true);" onerror="CryptoPaymentStats.onQRAltCodeLoad(false);"
      style="display: hidden;">

      <button onclick="CryptoPaymentStats.onQRAltCodeInit(); $('#qr').hide(); $('#qralt').show(); ">show alternative QR code</button>
      ```

paths:
  #TEST API
  /Ping/:
    get:
      tags:
        - Test API
      summary: Ping
      description: To test your API credentials.
      operationId: testApiPing
      parameters:
        - name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      result:
                        type: string
                        example: "pong"
                        description: "Response for every Ping request"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  #PAYMENT API
  /GetRate/:
    get:
      tags:
        - Payment API
      summary: Get Rate
      description: |-
        Displays information on the rate and amount to the customer. Should be refreshed on the GUI every five seconds until StartPayment is called.<br><br>

        ![GetRateWidgetImage](images/GetRate.png)

      operationId: getRate
      parameters:
        -
          name: pos_id
          in: query
          example: "POS1"
          description: "Point of service identification number for your reference (e.g. POS1, WEB1, ...) - max. 36 characters, allowed characters A-Za-z0-9._-"
          required: true
          schema:
            type: string
        -
          name: invoice_currency
          in: query
          example: "EUR"
          description: "Currency code for FIAT currency on invoice (EUR, USD..)"
          required: true
          schema:
            type: string
        -
          name: invoice_amount
          in: query
          example: "48.25"
          description: "Amount on invoice for FIAT currency"
          required: true
          schema:
            type: string
        -
          name: currency
          in: query
          example: "BTC"
          description: "Cryptocurrency symbol (BTC, ETH..)"
          required: true
          schema:
            type: string
        -
          name: accept_zero_confirmations
          in: query
          example: true
          description: "Confirms small payment with zero confirmations (use only when POS is under video surveillance)"
          schema:
            type: boolean
        -
          name: require_kyt_for_confirmation
          in: query
          example: false
          description: "Require KYT check to succeed before confirming the payment (default false)"
          schema:
            type: boolean
        -
          name: wallet_app_id
          in: query
          example: "c687c043-6dbc-446f-bc8e-e3e32a3e278c"
          description: "Add app ID if you want QR code for particular Wallet App"
          schema:
            type: string
        -
          name: sid
          in: query
          description: "Sub Account ID"
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      invoice_amount:
                        type: string
                        example: "48.25"
                        description: "Amount on invoice for FIAT currency"
                      invoice_currency:
                        type: string
                        example: "EUR"
                        description: "Currency code for FIAT currency on invoice (EUR, USD..)"
                      currency:
                        type: string
                        example: "BTC"
                        description: "Cryptocurrency symbol (BTC, ETH..)"
                      rate:
                        type: string
                        example: "27795.3966"
                        nullable: true
                        description: "Exchange rate"
                      amount_exchange:
                        type: string
                        example: "0.00701496"
                        description: "Amount to exchange to get value on the invoice"
                      network_processing_fee:
                        type: string
                        example: "0.00000152"
                        description: "Amount needed to transfer cryptocurrency from merchant to exchange"
                      amount:
                        type: string
                        example: "0.00701648"
                        description: "Total amount to pay"
                      fast_transaction_fee:
                        type: string
                        example: "0.00000009"
                        description: "Minimum TX fee/Gas price for fast transaction."
                      fast_transaction_fee_currency:
                        type: string
                        example: "BTC/Byte"
                        description: "Currency for fast_transaction_fee (e.g.: BTC/byte, Gwei/Gas)"
                      wait_time:
                        type: string
                        example: "5 seconds"
                        description: "Expected time to confirm"
                      sid:
                        type: string
                        example: null
                        description: "Sub Account ID"
                      payment_id:
                        type: string
                        example: "123e4567-e89b-12d3-a456-426614174000"
                        description: "Payment ID received from GetRate or StartPayment"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
                  - title: Error - amountExceedsTransactionLimit
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Invoice amount is too high."
                        description: "Error description"
                      err_code:
                        type: string
                        example: "amountExceedsTransactionLimit"
                        description: "Error code"
                      additional:
                        type: object
                        description: "Additional info about error"
                        properties:
                          limit:
                            type: string
                            example: "1000000"
                            description: "Limit amount"
                          invoice_currency:
                            type: string
                            example: "USD"
                            description: "Currency code for FIAT currency on invoice (EUR, USD..)"
      security:
        - BasicAuth: []
  /GetRates/:
    get:
      tags:
        - Payment API
      summary: Get Rates
      description: |-
        Returns information on the rate and amount for multiple crypto currencies.<br><br>


      operationId: getRates
      parameters:
        -
          name: pos_id
          in: query
          example: "POS1"
          description: "Point of service identification number for your reference (e.g. POS1, WEB1, ...) - max. 36 characters, allowed characters A-Za-z0-9._-"
          required: true
          schema:
            type: string
        -
          name: invoice_currency
          in: query
          example: "EUR"
          description: "Currency code for FIAT currency on invoice (EUR, USD..)"
          required: true
          schema:
            type: string
        -
          name: invoice_amount
          in: query
          example: "48.25"
          description: "Amount on invoice for FIAT currency"
          required: true
          schema:
            type: string
        -
          name: currencies
          in: query
          example: "BTC,ETH"
          description: "List of cryptocurrency symbols (BTC, ETH..)"
          required: true
          schema:
            type: string
        -
          name: accept_zero_confirmations
          in: query
          example: true
          description: "Confirms small payment with zero confirmations (use only when POS is under video surveillance)"
          schema:
            type: boolean
        -
          name: require_kyt_for_confirmation
          in: query
          example: false
          description: "Require KYT check to succeed before confirming the payment (default false)"
          schema:
            type: boolean
        -
          name: wallet_app_id
          in: query
          example: "c687c043-6dbc-446f-bc8e-e3e32a3e278c"
          description: "Add app ID if you want QR code for particular Wallet App"
          schema:
            type: string
        -
          name: sid
          in: query
          description: "Sub Account ID"
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      payment_id:
                        type: string
                        example: "123e4567-e89b-12d3-a456-426614174000"
                        description: "Payment ID received from GetRate or StartPayment"
                      invoice_amount:
                        type: string
                        example: "48.25"
                        description: "Amount on invoice for FIAT currency"
                      invoice_currency:
                        type: string
                        example: "EUR"
                        description: "Currency code for FIAT currency on invoice (EUR, USD..)"
                      sid:
                        type: string
                        example: null
                        description: "Sub Account ID"
                      currencies:
                        type: object
                        properties:
                          BTC:
                            type: object
                            properties:
                              currency:
                                type: string
                                example: "BTC"
                                description: "Cryptocurrency symbol (BTC, ETH..)"
                              rate:
                                type: string
                                example: "27795.3966"
                                nullable: true
                                description: "Exchange rate"
                              amount_exchange:
                                type: string
                                example: "0.00701496"
                                description: "Amount to exchange to get value on the invoice"
                              network_processing_fee:
                                type: string
                                example: "0.00000152"
                                description: "Amount needed to transfer cryptocurrency from merchant to exchange"
                              amount:
                                type: string
                                example: "0.00701648"
                                description: "Total amount to pay"
                              fast_transaction_fee:
                                type: string
                                example: "0.00000009"
                                description: "Minimum TX fee/Gas price for fast transaction."
                              fast_transaction_fee_currency:
                                type: string
                                example: "BTC/Byte"
                                description: "Currency for fast_transaction_fee (e.g.: BTC/byte, Gwei/Gas)"
                              wait_time:
                                type: string
                                example: "5 seconds"
                                description: "Expected time to confirm"
                          ETH:
                            type: object
                            properties:
                              err:
                                type: string
                                example: "This currency currently not available."
                                description: "Error description"
                              err_code:
                                type: string
                                example: "currencyNotAvailable"
                                description: "Error code"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /StartPayment/:
    post:
      tags:
        - Payment API
      summary: Start Payment
      description: |-
        StartPayment is called when the customer confirms that they will pay in crypto. If set, account level settings for auto-accepting mismatching payment amounts may result in a different confirmed amount than the original amount invoiced.<br>

        ![GetRateWidgetImage](images/StartPayment.png)

      operationId: startPayment
      requestBody:
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              required:
                    - pos_id
                    - invoice_amount
                    - currency
                    - invoice_currency
                    - payer_ip_address
                    - payer_id
              properties:
                pos_id:
                  type: string
                  example: "POS1"
                  description: "Point of service identification number for your reference (e.g. POS1, WEB1, ...) - max. 36 characters, allowed characters A-Za-z0-9._-"
                payment_id:
                  type: string
                  example: "123e4567-e89b-12d3-a456-426614174000"
                  description: "Payment ID received from GetRate or StartPayment"
                invoice_currency:
                  type: string
                  example: "EUR"
                  description: "Currency code for FIAT currency on invoice (EUR, USD..)"
                invoice_amount:
                  type: string
                  example: "48.25"
                  description: "Amount on invoice for FIAT currency"
                currency:
                  type: string
                  example: "BTC"
                  description: "Cryptocurrency symbol (BTC, ETH..)"
                reference_no:
                  type: string
                  example: "12-23-456"
                  description: "Reference number for your record (e.g. invoice or order number)"
                accept_zero_confirmations:
                  type: boolean
                  example: true
                  description: "Confirms small payment with zero confirmations (use only when POS is under video surveillance)"
                require_kyt_for_confirmation:
                  type: boolean
                  example: false
                  description: "Require KYT check to succeed before confirming the payment (default false)"
                payer_ip_address:
                  type: string
                  example: "1.1.1.1"
                  description: "The IP address associated with the payer"
                payer_email:
                  type: string
                  description: "The e-mail address associated with the payer (if this parameter is used, POST method must be used instead of GET)"
                payer_kyc_pin:
                  type: string
                  description: "KYC PIN code provided by consumer after using Request KYC endpoint"
                payer_id:
                  type: string
                  description: "Merchant-side payer identifier (max. 64 characters, allowed: 'A'-'Z', 'a'-'z', '0'-'9', '.', '&#95;' and '-'). If payer_type and other payer data are specified, then a new entry will be added to Reports -> My Payers with this payer ID."
                payer_type:
                  type: string
                  example: "individual"
                  description: "Payer Type (valid values are 'company' and 'individual')"
                payer_company:
                  type: string
                  example: "Company Ltd"
                  description: "Company Name (required when payer_type is 'company'; not allowed otherwise)"
                payer_first_name:
                  type: string
                  example: "John"
                  description: "First Name (required when payer_type is 'individual'; not allowed otherwise)"
                payer_last_name:
                  type: string
                  example: "Smith"
                  description: "Last Name (required when payer_type is 'individual'; not allowed otherwise)"
                payer_country:
                  type: string
                  example: "XX"
                  description: "ISO 3166 alpha-2 code of either company headquarters or individual's current country of residence (used only when payer_type is specified)"
                payer_date_of_birth:
                  type: string
                  format: date
                  example: "2001-12-31"
                  description: "Date of Birth (allowed only when payer_type is 'individual')"
                payer_country_of_birth:
                  type: string
                  example: "XX"
                  description: "ISO 3166 alpha-2 code of individual's country of birth (allowed only when payer_type is 'individual')"
                payer_date_of_incorporation:
                  type: string
                  format: date
                  example: "2001-12-31"
                  description: "Date of Incorporation (allowed only when payer_type is 'company')"
                auto_accept_underpayment:
                  type: boolean
                  description: "Automatically modify invoice_amount and accept the payment if paid amount is lower than requested (allowed values: 'true' or 'false'). If this field is not set, a default value configured on the account will be used."
                auto_accept_underpayment_min:
                  type: string
                  description: "Only apply auto_accept_underpayment setting if the paid amount corresponds to at least this value (in invoice_currency). If this field is not set, a default value configured on the account will be used."
                auto_accept_overpayment:
                  type: boolean
                  description: "Automatically modify invoice_amount and accept the payment if paid amount is higher than requested (allowed values: 'true' or 'false'). If this field is not set, a default value configured on the account will be used."
                auto_accept_overpayment_max:
                  type: string
                  description: "If auto_accept_overpayment setting is set, only accept up to this value (in invoice_currency) and leave the rest available for refund. If this field is not set, a default value configured on the account will be used."
                auto_accept_late_payment:
                  type: boolean
                  description: "Automatically modify and accept the payment if transaction was received late and either the paid amount is similar to requested or accepting it is allowed by the other `auto_accept_` conditions (allowed values: 'true' or 'false'). If this field is not set, a default value configured on the account will be used."
                allow_top_off_hours:
                  type: integer
                  description: "Allow payer to top-off the payment within this many hours since calling StartPayment; disable top-off if this value is 0. If this field is not set, a default value configured on the account will be used."
                auto_accept_other_currency:
                  type: boolean
                  description: "Automatically modify crypto currency on payment and accept the payment if transaction was received for different crypto currency than `StartPayment` API was called with (allowed values: 'true' or 'false'). If this field is not set, a default value configured on the account will be used."
                dynamic_pricing:
                  type: boolean
                  description: |
                    Automatically accept paid crypto amount using the rate at the time of accepting the payment (allowed values: 'true' or 'false') - this option is not compatible with discounts and tokenback rewards <br><br>
                      If true: <br>
                      <ul>
                        <li>request fields invoice_amount, auto_accept_underpayment, auto_accept_underpayment_min, auto_accept_overpayment, auto_accept_overpayment_max, auto_accept_late_payment and sid are not allowed and</li>
                        <li>only fields which are not related to the amount are returned in response (e.g., rate is returned as null)</li>
                      </ul>
                payer_user_agent:
                  type: string
                  example: "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.159 Safari/537.36"
                  description: "Payer's User-Agent when API is used for website payments integration"
                wallet_app_id:
                  type: string
                  example: "c687c043-6dbc-446f-bc8e-e3e32a3e278c"
                  description: "Add app ID if you want QR code for particular Wallet App"
                sid:
                  type: string
                  description: "Sub Account ID"
                website_id:
                  type: string
                  description: "Website ID whose webhook url will be used when sending payment related webhooks"
                webhook_url:
                  type: string
                  description: "Optionally set this value if you want to override webhook URL set in Account Settings for particular payment (if used it will also override webhook URL set on website)."
                redirect_url_on_success:
                  type: string
                  description: "When sharing access URL with your customers, set URL to where you want to redirect them if payment will be successful. If set, any redirects from website or your account will be overridden.

                  > Four query-string parameters will be added to your URL (pos_id, currency, payment_id, address)."
                redirect_url_on_failure:
                  type: string
                  description: "When sharing access URL with your customers, set URL to where you want to redirect them if payment won't be successful. If set, any redirects from website or your account will be overridden.

                  > Four query-string parameters will be added to your URL (pos_id, currency, payment_id, address)."
                item_name:
                  type: string
                  description: "Item name. Provides additional context about the product or service for payment transaction."
                user:
                  type: string
                  example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
                  description: "Account ID of a Sub-Merchant you are calling API endpoint for."
        required: true
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      payment_id:
                        type: string
                        example: "123e4567-e89b-12d3-a456-426614174000"
                        description: "Payment ID received from GetRate or StartPayment"
                      invoice_amount:
                        type: string
                        example: "48.25"
                        description: "Amount on invoice for FIAT currency"
                      invoice_currency:
                        type: string
                        example: "EUR"
                        description: "Currency code for FIAT currency on invoice (EUR, USD..)"
                      currency:
                        type: string
                        example: "BTC"
                        description: "Cryptocurrency symbol (BTC, ETH..)"
                      currency_original:
                        type: string
                        example: "USDC_POLYGON"
                        description: "Original cryptocurrency symbol if it was replaced with a compatible currency"
                      rate:
                        type: string
                        example: "27795.3966"
                        nullable: true
                        description: "Exchange rate"
                      amount_exchange:
                        type: string
                        example: "0.00701496"
                        description: "Amount to exchange to get value on the invoice"
                      network_processing_fee:
                        type: string
                        example: "0.00000152"
                        description: "Amount needed to transfer cryptocurrency from merchant to exchange"
                      amount:
                        type: string
                        example: "0.00701648"
                        description: "Total amount to pay"
                      notices:
                        type: array
                        description: Array of objects with text messages. Each notification consists out of custom code and message.
                        items:
                          type: object
                          properties:
                            code:
                              type: string
                              example: "useEthErc20"
                            message:
                              type: string
                              example: "You have selected to use USDT (ERC20) tokens. Please ensure you are using USDT (ERC20) tokens or your payment will be lost."
                      fast_transaction_fee:
                        type: string
                        example: "0.00000009"
                        description: "Minimum TX fee/Gas price for fast transaction."
                      fast_transaction_fee_currency:
                        type: string
                        example: "BTC/Byte"
                        description: "Currency for fast_transaction_fee (e.g.: BTC/byte, Gwei/Gas)"
                      wait_time:
                        type: string
                        example: "5 seconds"
                        description: "Expected time to confirm"
                      sid:
                        type: string
                        example: null
                        description: "Sub Account ID"
                      address:
                        type: string
                        example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                        description: "Address for payment"
                      qr:
                        type: string
                        example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69?amount=0.00843504"
                        description: "String for qr code that includes cryptocurrency, address and amount"
                      qr_alt:
                        type: string
                        example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                        description: "Alternative string for qr code for legacy wallets including address only"
                      qr_img:
                        type: string
                        example: "https://api.forumpay.com/pay/qr/?d=38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                        description: "URL for qr code image download"
                      qr_alt_img:
                        type: string
                        example: "https://api.forumpay.com/pay/qr/?d=bitcoin%3A38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69%3Famount%3D0.00701648"
                        description: "URL for qr_alt code image download"
                      access_url:
                        type: string
                        example: ""
                        description: "URL that can be used to access the payment. Can also be used to present the payment in an iframe."
                      beneficiary_vasp_details:
                        type: object
                        description: Object with beneficiary details for depositing from another service. They might ask your customer for the following information when sending crypto to us to make sure the transfer complies with regulations.
                        properties:
                          beneficiary_name:
                            type: string
                            example: "John Smith"
                            description: 'Beneficiary Name'
                          beneficiary_vasp:
                            type: string
                            example: "VASP"
                            description: 'Virtual Asset Service Provider'
                          beneficiary_vasp_did:
                            type: string
                            example: "did:ethr:0x0000000000000000000000000000000000000000"
                            description: 'Virtual Asset Service Provider Decentralized Identifier'
                          address:
                            type: string
                            example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                            description: "Address for payment"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /CheckPayment/:
    get:
      tags:
        - Payment API
      summary: Check Payment
      description: |-
        CheckPayment checks the payment on the blockchain and returns if the transaction has been confirmed or not.
        It should be refreshed periodically until confirmed=true or CancelPayment must be called if the payment will not be completed. <br><br>

        ![GetRateWidgetImage](images/CheckPayment.png)

      operationId: paymentCheckPayment
      parameters:
        -
          name: pos_id
          in: query
          example: "POS1"
          description: "Point of service identification number for your reference (e.g. POS1, WEB1, ...) - max. 36 characters, allowed characters A-Za-z0-9._-"
          required: true
          schema:
            type: string
        -
          name: currency
          in: query
          example: "BTC"
          description: "Cryptocurrency symbol (BTC, ETH..)"
          required: true
          schema:
            type: string
        -
          name: payment_id
          in: query
          example: "123e4567-e89b-12d3-a456-426614174000"
          description: "Payment ID received from GetRate or StartPayment"
          required: true
          schema:
            type: string
        -
          name: address
          in: query
          example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
          description: "Address for payment"
          required: true
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string

      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      reference_no:
                        type: string
                        example: "12-23-456"
                        description: "Optional reference number for your record (e.g. invoice or order number)"
                      invoice_amount:
                        type: string
                        example: "48.25"
                        description: "Amount on invoice for FIAT currency"
                      original_invoice_amount:
                        type: string
                        example: null
                        description: "If a different invoice amount was accepted, this field stores the initially invoiced amount."
                      invoice_currency:
                        type: string
                        example: "EUR"
                        description: "Currency code for FIAT currency on invoice (EUR, USD..)"
                      currency:
                        type: string
                        example: "BTC"
                        description: "Cryptocurrency symbol (BTC, ETH..)"
                      currency_original:
                        type: string
                        example: "USDC_POLYGON"
                        description: "Original cryptocurrency symbol if it was replaced with a compatible currency"
                      amount:
                        type: string
                        example: "0.00701648"
                        description: "Total amount to pay"
                      original_amount:
                        type: string
                        example: null
                        description: "If a different amount was accepted, this field holds the original amount"
                      payment:
                        type: string
                        example: "0.00701648"
                        description: "Received amount of payment"
                      confirmations:
                        type: integer
                        example: 0
                        description: "Received confirmations of payment"
                      min_confirmations:
                        type: integer
                        example: 0
                        description: "Minimum confirmations to wait (this is informal data. Always wait till confirmed=true)"
                      confirmed:
                        type: boolean
                        example: false
                        description: "Is transaction successful and confirmed"
                      confirmed_time:
                        type: string
                        description: "Time of confirmation"
                      cancelled:
                        type: boolean
                        example: true
                        description: "Is cancellation successful"
                      cancelled_time:
                        type: string
                        description: "Time of cancellation"
                      last_transaction_time:
                        type: string
                        description: "Time of last blockchain transaction"
                      inserted:
                        type: string
                        example: "2021-08-06 08:23:24"
                        description: "Date and time of the transaction"
                      type:
                        type: string
                        example: "Sell"
                        description: "Type of order"
                      access_url:
                        type: string
                        example: ""
                        description: "URL that can be used to access the payment. Can also be used to present the payment in an iframe."
                      unconfirmed_amount:
                        type: string
                        description: "Cryptocurrency value of amount that was either underpaid or was paid after cancellation"
                      unconfirmed_invoice_amount:
                        type: string
                        description: "FIAT currency value of amount that was either underpaid or was paid after cancellation"
                      unconfirmed_overpayment_amount:
                        type: string
                        description: "Cryptocurrency value of amount that was overpaid and can be accepted via AcceptOverpayment endpoint"
                      unconfirmed_overpayment_invoice_amount:
                        type: string
                        description: "FIAT currency value of amount that was overpaid and can be accepted via AcceptOverpayment endpoint"
                      refund_amount_opened:
                        type: string
                        example: ""
                        description: "Remaining amount available to refund (if refund is possible)"
                      refund:
                        type: string
                        example: ""
                        description: "Full refund amount (if refund is possible)"
                      refund_status:
                        type: string
                        example: null
                        description: 'Status message of a refund. Possible statuses: "Refund needed", "Refund completed", "Refund can not be sent: amount is lower than blockchain tx fee.", "Refund Email Sent".'
                      blocked_alert_level:
                        type: string
                        example: "high"
                        description: 'Alert level if payment is blocked ("severe", "high", "medium", "low" or "unknown")'
                      reason:
                        type: string
                        example: "other"
                        description: "Consumer's reason for payment cancellation (choices: qr_code_problem, no_wallet, curious, bad_rate, other)"
                      state:
                        type: string
                        example: "waiting"
                        description: |
                          Payment states:
                          "waiting", "processing", "cancelled", "confirmed", "zero_confirmed", "underpayment", "blocked"


                          - waiting > cancelled
                          - waiting > processing [> zero_confirmed] > confirmed
                          - waiting > processing > cancelled
                          - waiting > underpayment > cancelled


                          Accepting underpayments or payments received after cancellation:
                          - ... > underpayment > processing > ...
                          - ... > cancelled > processing > ...
                      sid:
                        type: string
                        example: null
                        description: "Sub Account ID"
                      status:
                        type: string
                        example: "Waiting for transaction."
                        description: "Payment status description for user"
                      kyt_result:
                        type: string
                        example: "lowRisk"
                        description: |-
                            KYT check result, possible values are:
                            - `noKYT`: KYT was not performed,
                            - `waitingForKYT`: KYT was started but it wasn't yet processed,
                            - `noAlert`: KYT was processed, no alerts found,
                            - `lowRisk`: KYT was processed, low risk alerts found, but payment will be processed,
                            - `mediumRisk`: KYT was processed, medium risk alerts found and payment will be blocked,
                            - `highRisk`: KYT was processed, high risk alert found and payment will be blocked,
                            - `severeRisk`: KYT was processed, severe risk alert found and payment will be blocked.
                      wait_time:
                        type: string
                        example: "5 seconds"
                        description: "Expected time to confirm"
                      underpayment:
                        type: object
                        description: Object with underpayment details to complete payment.
                        properties:
                          address:
                            type: string
                            example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                            description: "Address for payment"
                          missing_amount:
                            type: string
                            description: "Amount missing from initial payment to complete payment."
                          qr:
                            type: string
                            example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69?amount=0.00843504"
                            description: "String for qr code that includes cryptocurrency, address and amount"
                          qr_alt:
                            type: string
                            example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                            description: "Alternative string for qr code for legacy wallets including address only"
                          qr_img:
                            type: string
                            example: "https://api.forumpay.com/pay/qr/?d=38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                            description: "URL for qr code image download"
                          qr_alt_image:
                            type: string
                            example: "https://api.forumpay.com/pay/qr/?d=bitcoin%3A38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69%3Famount%3D0.00701648"
                            description: "URL for qr_alt code image download"
                      subscription_id:
                        type: string
                        description: "Optional. ID of a subscription for which payment was started."
                      subscription_rebill_amount:
                        type: string
                        example: "9.99"
                        description: "Optional. Amount payment was started for and will be billed after every rebill_cycle days (if not changed)."
                      subscription_rebill_currency:
                        type: string
                        example: "USD"
                        description: "Optional. Fiat currency."
                      subscription_rebill_cycle:
                        type: string
                        example: "7"
                        description: "Optional. Rebill cycle in days."
                      subscription_plan_name:
                        type: string
                        example: "Monthly Plan 1."
                        description: "Optional. Name of the Subscription Plan for which payment was started."
                      payer_id:
                        type: string
                        description: "Merchant-side payer identifier set for this transaction"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /CancelPayment/:
    get:
      tags:
        - Payment API
      summary: Cancel Payment
      description: |
        You may call Cancel Payment to cancel any payment where the transfer
        will not be sent for any reason. The payment can not be cancelled when the
        blockchain transaction is already sent.
      operationId: paymentApiCancelPayment
      parameters:
        -
          name: pos_id
          in: query
          example: "POS1"
          description: "Point of service identification number for your reference (e.g. POS1, WEB1, ...) - max. 36 characters, allowed characters A-Za-z0-9._-"
          required: true
          schema:
            type: string
        -
          name: currency
          in: query
          example: "BTC"
          description: "Cryptocurrency symbol (BTC, ETH..)"
          required: true
          schema:
            type: string
        -
          name: payment_id
          in: query
          example: "123e4567-e89b-12d3-a456-426614174000"
          description: "Payment ID received from GetRate or StartPayment"
          required: true
          schema:
            type: string
        -
          name: address
          in: query
          example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
          description: "Address for payment"
          required: true
          schema:
            type: string
        -
          name: reason
          in: query
          example: "other"
          description: |
            Consumer's reason for payment cancellation
            (choices: qr_code_problem, no_wallet, curious, bad_rate,
            other)
          schema:
            type: string
        -
          name: comment
          in: query
          example: "test"
          description: "Additional comment for cancellation reason"
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      cancelled:
                        type: boolean
                        example: true
                        description: "Is cancellation successful"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /AcceptPayment/:
    get:
      tags:
        - Payment API
      summary: Accept Payment
      description: |
        Accepts the payment in the case an under payment is made. The
        accepted_amount parameter must match the payment response
        received from the CheckPayment call.
      operationId: acceptPayment
      parameters:
        -
          name: pos_id
          in: query
          example: "POS1"
          description: "Point of service identification number for your reference (e.g. POS1, WEB1, ...) - max. 36 characters, allowed characters A-Za-z0-9._-"
          required: true
          schema:
            type: string
        -
          name: payment_id
          in: query
          example: "123e4567-e89b-12d3-a456-426614174000"
          description: "Payment ID received from GetRate or StartPayment"
          required: true
          schema:
            type: string
        -
          name: currency
          in: query
          example: "BTC"
          description: "Cryptocurrency symbol (BTC, ETH..)"
          required: true
          schema:
            type: string
        -
          name: accepted_amount
          in: query
          example: "0.0100000"
          description: "Amount of payment that is being accepted (should match unconfirmed_amount)"
          schema:
            type: string
        -
          name: accepted_invoice_amount
          in: query
          example: "10.0"
          description: "Amount of payment being accepted for FIAT currency (should match unconfirmed_invoice_amount)"
          required: true
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      success:
                        type: boolean
                        example: true
                        description: "Indicates successful operation"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /AcceptOverpayment/:
    get:
      tags:
        - Payment API
      summary: Accept Overpayment
      description: |
        Accepts the overpaid amount as a new payment in the case an overpayment
        is made. The accepted_overpayment_amount and accepted_overpayment_invoice_amount
        parameters must match the appropriate fields in response received from the CheckPayment call.
      operationId: acceptOverpayment
      parameters:
        -
          name: payment_id
          in: query
          example: "123e4567-e89b-12d3-a456-426614174000"
          description: "ID of the confirmed payment which has an overpaid amount"
          required: true
          schema:
            type: string
        -
          name: accepted_overpayment_amount
          in: query
          example: "0.0100000"
          description: "Amount of overpayment that is being accepted (must match unconfirmed_overpayment_amount from CheckPayment response)"
          required: true
          schema:
            type: string
        -
          name: accepted_overpayment_invoice_amount
          in: query
          example: "10.0"
          description: "Amount of overpayment being accepted for FIAT currency (must match unconfirmed_overpayment_invoice_amount from CheckPayment response)"
          required: true
          schema:
            type: string
        -
          name: user
          in: query
          schema:
            type: string
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      success:
                        type: boolean
                        example: true
                        description: "Indicates successful operation"
                      new_payment_id:
                        type: string
                        example: "123e4567-e89b-12d3-a456-426614174000"
                        description: "ID of the newly created payment"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /RefundPayment/:
    get:
      tags:
        - Payment API
      summary: Refund Payment
      description: |
        Refunds the payment. The refund_amount parameter must match the refund_amount_opened
        response received from the CheckPayment call.
      operationId: refundPayment
      parameters:
        -
          name: pos_id
          in: query
          example: "POS1"
          description: "Point of service identification number for your reference (e.g. POS1, WEB1, ...) - max. 36 characters, allowed characters A-Za-z0-9._-"
          required: true
          schema:
            type: string
        -
          name: payment_id
          in: query
          example: "123e4567-e89b-12d3-a456-426614174000"
          description: "Payment ID received from GetRate or StartPayment"
          required: true
          schema:
            type: string
        -
          name: currency
          in: query
          example: "BTC"
          description: "Cryptocurrency symbol (BTC, ETH..)"
          required: true
          schema:
            type: string
        -
          name: address_out
          in: query
          example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
          description: "The target address that should receive the refunded amount minus networking fees"
          required: true
          schema:
            type: string
        -
          name: refund_amount
          in: query
          example: "0.0100000"
          description: "Amount of cryptocurrency that should be refunded (should match refund_amount_opened)"
          required: true
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      wait_time:
                        type: string
                        example: "5 seconds"
                        description: "Expected time to confirm"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /RequestRefund/:
    get:
      tags:
        - Payment API
      summary: Request Refund
      description: |
        Trigger sending of refund information to the consumer. The payment_id parameter must match the payment_id response received from the StartPayment call.
      operationId: requestRefund
      parameters:
        -
          name: payment_id
          in: query
          example: "123e4567-e89b-12d3-a456-426614174000"
          description: "Payment ID received from GetRate or StartPayment"
          required: true
          schema:
            type: string
        -
          name: email
          in: query
          example: "john.doe@example.org"
          description: "Consumer Email to finish refund on their own"
          required: true
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
        -
          name: allow_top_off_hours
          in: query
          example: 240
          description: "Allow payer to top-off the payment within this many hours since calling StartPayment; disable top-off if this value is 0. If this field is set, this will override top-off value on this payment. If it is not set, top off on payment will not be changed (e.g. if already enabled on payment, link in email will allow top-offs). This field has no effect when the refund is partial and payment is already confirmed."
          schema:
            type: integer
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      success:
                        type: boolean
                        example: true
                        description: "Indicates successful operation"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /GetCurrencyList/:
    get:
      tags:
        - Payment API
      summary: Get Currency List
      description: Get list of all currencies
      operationId: getCurrencyList
      parameters:
        -
          name: invoice_currency
          in: query
          example: "EUR"
          description: "Currency code for FIAT currency on invoice (EUR, USD..)"
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: array
                    items:
                      type: object
                      properties:
                        currency:
                          type: string
                          example: "BTC"
                          description: "Cryptocurrency symbol (BTC, ETH..)"
                        currency_name:
                          type: string
                          example:
                           - "Bitcoin"
                           - "Ethereum"
                           - "Tron"
                           - "Ripple"
                           - "Pol"
                           - "USD Coin"
                           - "Tether USD"
                          description: "Currency name"
                        blockchain_name:
                          type: string
                          example:
                           - "Bitcoin"
                           - "Ethereum"
                           - "Tron"
                           - "Ripple"
                           - "Polygon"
                          description: "Blockchain name"
                        description:
                          type: string
                          description: "Currency description"
                        icon_url:
                          type: string
                          description: "URL address of the currency icon"
                        status:
                          type: string
                          enum : ["OK", "not available"]
                          description: "Status of currency"
                        zero_confirmations_enabled:
                          type: string
                          enum: ["-1", "0", "1"]
                          example: "1"
                          description: "If currency supports zero confirmations, -1 = zero confirmation forced, 0 = not available, 1 = available"
                        currency_fiat:
                          type: string
                          description: "Invoice currency"
                        rate:
                          type: string
                          example: "27795.3966"
                          nullable: true
                          description: "Exchange rate"
                        sell_status:
                          type: string
                          enum : ["OK", "not available"]
                          description: "Status if crypto is available for selling"
                        sell_rate:
                          type: string
                          example: "27795.3966"
                          nullable: true
                          description: "Exchange rate for selling"
                        sell_min_invoice_amount:
                          type: string
                          example: "0.15"
                          nullable: true
                          description: "Minimum invoice amount when selling"
                        sell_max_invoice_amount:
                          type: string
                          example: "100.00"
                          nullable: true
                          description: "Maximum invoice amount when selling"
                        sell_network_processing_fee:
                          type: string
                          example: "0.00000226"
                          nullable: true
                          description: "Amount needed to transfer cryptocurrency when selling"
                        buy_status:
                          type: string
                          enum : ["OK", "not available"]
                          description: "Status if currency is available for buying"
                        buy_rate:
                          type: string
                          example: "27795.3966"
                          nullable: true
                          description: "Exchange rate for buying"
                        buy_min_invoice_amount:
                          type: string
                          example: "1.22"
                          nullable: true
                          description: "Minimium invoice amount when buying"
                        buy_max_invoice_amount:
                          type: string
                          example: "100.00"
                          nullable: true
                          description: "Maximum invoice amount when buying"
                        buy_network_processing_fee:
                          type: string
                          example: "0.00004375"
                          nullable: true
                          description: "Amount needed to transfer cryptocurrency when buying"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /GetTransactions/:
    get:
      tags:
        - Payment API
      summary: Get Transactions
      description: GetTransactions returns an array of transactions for the current merchant.
      operationId: getTransactions
      parameters:
        -
          name: date_from
          in: query
          example: 2020-01-01
          description: "Limit returned transactions to those created at given date and after it"
          schema:
              type: string
        -
          name: date_to
          in: query
          example: 2020-12-31
          description: "Limit returned transactions to those created at given date and before it"
          schema:
              type: string
        -
          name: offset
          in: query
          example: 0
          description: "How many payments to skip (default 0)"
          schema:
            type: integer
        -
          name: limit
          in: query
          example: 20
          description: "Limit how many payments to request (default 20, max 50)"
          schema:
            type: integer
        -
          name: reference_no
          in: query
          example: "12-23-456"
          description: "Reference number for your record (e.g. invoice or order number)"
          schema:
            type: string
        -
          name: pos_id
          in: query
          example: "POS1"
          description: "Point of service identification number for your reference (e.g. POS1, WEB1, ...) - max. 36 characters, allowed characters are: A-Za-z0-9._-"
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: array
                    items:
                      type: object
                      properties:
                        state:
                          type: string
                          example: "waiting"
                          description: |
                            Payment states:
                            "waiting", "processing", "cancelled", "confirmed", "zero_confirmed", "underpayment", "blocked"


                            - waiting > cancelled
                            - waiting > processing [> zero_confirmed] > confirmed
                            - waiting > processing > cancelled
                            - waiting > underpayment > cancelled


                            Accepting underpayments or payments received after cancellation:
                            - ... > underpayment > processing > ...
                            - ... > cancelled > processing > ...
                        status:
                          type: string
                          example: "Waiting for transaction."
                          description: "Payment status description for user"
                        pos_id:
                          type: string
                          example: "POS1"
                          description: "Point of service identification number for your reference (e.g. POS1, WEB1, ...) - max. 36 characters, allowed characters A-Za-z0-9._-"
                        payment_id:
                          type: string
                          example: "123e4567-e89b-12d3-a456-426614174000"
                          description: "Payment ID received from GetRate or StartPayment"
                        invoice_currency:
                          type: string
                          example: "EUR"
                          description: "Currency code for FIAT currency on invoice (EUR, USD..)"
                        invoice_amount:
                          type: string
                          example: "48.25"
                          description: "Amount on invoice for FIAT currency"
                        original_invoice_amount:
                          type: string
                          example: null
                          description: "If a different invoice amount was accepted, this field stores the initially invoiced amount."
                        currency:
                          type: string
                          example: "BTC"
                          description: "Cryptocurrency symbol (BTC, ETH..)"
                        amount:
                          type: string
                          example: "0.00701648"
                          description: "Total amount to pay"
                        address:
                          type: string
                          example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                          description: "Address for payment"
                        type:
                          type: string
                          example: "Sell"
                          description: "Type of order"
                        payment:
                          type: string
                          example: "0.00701648"
                          description: "Received amount of payment"
                        refund:
                          type: string
                          example: ""
                          description: "Full refund amount (if refund is possible)"
                        refund_amount_opened:
                          type: string
                          example: ""
                          description: "Remaining amount available to refund (if refund is possible)"
                        refund_status:
                          type: string
                          example: null
                          description: 'Status message of a refund. Possible statuses: "Refund needed", "Refund completed", "Refund can not be sent: amount is lower than blockchain tx fee.", "Refund Email Sent".'
                        inserted:
                          type: string
                          example: "2021-08-06 08:23:24"
                          description: "Date and time of the transaction"
                        confirmed:
                          type: boolean
                          example: false
                          description: "Is transaction successful and confirmed"
                        cancelled:
                          type: boolean
                          example: true
                          description: "Is cancellation successful"
                        double_spending_alert:
                          type: string
                          example: null
                          description: "Double spending alert"
                        accept_zero_confirmations:
                          type: boolean
                          example: true
                          description: "Confirms small payment with zero confirmations (use only when POS is under video surveillance)"
                        item_name:
                          type: string
                          example: ""
                          description: "Item name"
                        access_token:
                          type: string
                          example: "XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX"
                          description: "Access token for check payment access"
                        access_url:
                          type: string
                          example: ""
                          description: "URL that can be used to access the payment. Can also be used to present the payment in an iframe."
                        payer_ip_address:
                          type: string
                          example: "1.1.1.1"
                          description: "The IP address associated with the payer"
                        payer_id:
                          type: string
                          description: "Merchant-side payer identifier set for this transaction"
                        sid:
                          type: string
                          example: null
                          description: "Sub Account ID"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /GetWalletApps/:
    get:
      tags:
        - Payment API
      summary: Get Wallet Apps
      description: Get a list of all possible App wallets.
      operationId: getWallerApps
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: array
                    items:
                      type: object
                      properties:
                        id:
                          type: string
                          example: "27846ac7-9f56-4b28-a524-dc5d6fd29a01"
                          description: "ID"
                        name:
                          type: string
                          example: "Metamask"
                          description: "Wallet name"
                        image:
                          type: string
                          example: "metamask.png"
                          description: "Image"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /CreatePaymentLink/:
    post:
      tags:
        - Payment API
      summary: Create Payment Link
      description: Create new payment link and send it to the consumer (optional). Creating a payment link with an email is limited to 30 requests per hour (no limitation without email). Using Auto Accept fields in combination with `subscription_plan_id` is not allowed since settings will be taken from the subscription plan.
      operationId: createPaymentLink
      requestBody:
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              required:
                  - invoice_amount
                  - invoice_currency
                  - widget_type
              properties:
                  invoice_amount:
                    type: string
                    example: "48.25"
                    description: "Amount on invoice for FIAT currency"
                  invoice_currency:
                    type: string
                    example: "EUR"
                    description: "Currency code for FIAT currency on invoice (EUR, USD..)"
                  widget_type:
                    example: "1"
                    description: "Possible options are `0` (Payment only), `1` (Billing Address + Payment), `2` (Billing Address + Shipping Address + Payment) or `3` (Payment + Email)."
                    type: string
                  item_name:
                    example: "Car"
                    description: "Item name."
                    type: string
                  reference_no:
                    type: string
                    example: "12-23-456"
                    description: "Reference number for your record (e.g. invoice or order number)"
                  website_id:
                    type: string
                    description: "Website ID whose webhook url will be used when sending payment related webhooks"
                  webhook_url:
                    type: string
                    description: "Only available when using secure_link set to `true`. Optionally set this value if you want to override webhook URL set in Account Settings for particular payment (if used it will also override webhook URL set on website)."
                  redirect_url_on_success:
                    type: string
                    description: "Only available when using secure_link set to `true`. When sharing payment URL with your customers, set `redirect_url_on_success` to where you want to redirect them if payment will be successful. If set, any redirects from website or your account will be overridden.

                    > Four query-string parameters will be added to your URL (pos_id, currency, payment_id, address)."
                  redirect_url_on_failure:
                    type: string
                    description: "Only available when using secure_link set to `true`. When sharing payment URL with your customers, set `redirect_url_on_failure` to where you want to redirect them if payment won't be successful. If set, any redirects from website or your account will be overridden.

                    > Four query-string parameters will be added to your URL (pos_id, currency, payment_id, address)."
                  sid:
                    type: string
                    description: "Sub Account ID"
                  filter_countries:
                    example: "US|DE|SI"
                    description: "List of countries that can be entered in Shipping or Billing Address fields in 2 letter ISO 3166-1 format. Multiple countries can be separated using `|`."
                    type: string
                  locale:
                    example: "en-gb"
                    description: "Default widget language. Possible options are `en-gb`, `hi-in`, `ru-ru`, `es-es`."
                    type: string
                  email:
                    example: "john.doe@example.org"
                    description: "Customer Email to receive a payment link to."
                    type: string
                  secure_link:
                    example: "true"
                    description: "Create secure link. Secure payment links prevent changing any payment parameters."
                    type: boolean
                  payer_id:
                    type: string
                    description: "Merchant-side payer identifier (max. 64 characters, allowed: 'A'-'Z', 'a'-'z', '0'-'9', '.', '_' and '-')"
                  auto_accept_overpayment:
                    type: boolean
                    description: "Automatically modify invoice_amount and accept the payment if paid amount is higher than requested (allowed values: 'true' or 'false'). If this field is not set, a default value configured on the account will be used."
                  auto_accept_overpayment_max:
                    type: string
                    description: "If auto_accept_overpayment setting is set, only accept up to this value (in invoice_currency) and leave the rest available for refund. If this field is not set, a default value configured on the account will be used."
                  auto_accept_underpayment:
                    type: boolean
                    description: "Automatically modify invoice_amount and accept the payment if paid amount is lower than requested (allowed values: 'true' or 'false'). If this field is not set, a default value configured on the account will be used."
                  auto_accept_underpayment_min:
                    type: string
                    description: "Only apply auto_accept_underpayment setting if the paid amount corresponds to at least this value (in invoice_currency). If this field is not set, a default value configured on the account will be used."
                  auto_accept_late_payment:
                    type: boolean
                    description: "Automatically modify and accept the payment if transaction was received late and either the paid amount is similar to requested or accepting it is allowed by the other `auto_accept_` conditions (allowed values: 'true' or 'false'). If this field is not set, a default value configured on the account will be used."
                  allow_top_off_hours:
                    type: integer
                    description: "Allow payer to top-off the payment within this many hours since calling StartPayment; disable top-off if this value is 0. If this field is not set, a default value configured on the account will be used."
                  auto_accept_other_currency:
                    type: boolean
                    description: "Automatically modify crypto currency on payment and accept the payment if transaction was received for different crypto currency than selected (allowed values: 'true' or 'false'). If this field is not set, a default value configured on the account will be used."
                  payer_email:
                    type: string
                    example: "john@email.com"
                    description: "The e-mail address that will be associated with the payment (required in case of subscriptions)."
                  subscription_plan_id:
                    type: string
                    example: "a44c7cea-d37f-454f-ba6e-5a8bc28b4f19"
                    description: "Subscription plan ID"
                  allow_multiple_payments:
                    type: boolean
                    example: "true"
                    description: "You can create a single payment link to accept multiple payments. By default, `allow_multiple_payments` is set to `true`, allowing the link to be reused. If you set `allow_multiple_payments` to `false`, only one payment will be accepted, and the link will be deactivated immediately after the first successful transaction."
                  accept_zero_confirmations:
                    type: boolean
                    example: "true"
                    description: "Confirms small payment with zero confirmations (use only when POS is under video surveillance)."
                  user:
                    example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
                    description: "Account ID of a Sub-Merchant you are calling API endpoint for."
                    type: string
        required: true
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      url:
                        type: string
                        example: "https://widget.forumpay.com/pay/order?merchant_id=f2c3a854-65e7-4c80-9289-db4384c427b0&amp;order_amount=15.99&amp;order_currency=USD&amp;widget_type=0"
                        description: "Generated payment URL that can be used by customer to make a payment."
                      email_sent:
                        type: boolean
                        example: true
                        description: "Status whether email was sent or not. Present only if sending email was requested."
                      reason:
                        type: string
                        example: ""
                        description: "Reason for not sending the email. Present only if sending was requested and the email was not sent."
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  #FIXED PAYMENT ADDRESS API
  /GetPayerAddresses/:
    get:
      tags:
        - Fixed Payment Address API
      summary: Get payer addresses
      description: "Get all payer addresses, can be filtered by currency."
      operationId: getPayerAddresses
      parameters:
        -
          name: payer_id
          in: query
          description: "Merchant-side payer identifier (max. 64 characters, allowed: 'A'-'Z', 'a'-'z', '0'-'9', '.', '_' and '-')"
          required: true
          schema:
            type: string
        -
          name: currency
          in: query
          example: "BTC"
          description: "Cryptocurrency symbol (BTC, ETH..)"
          required: false
          schema:
            type: string
        -
          name: website_id
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Website ID whose webhook url will be used when sending payment related webhooks"
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: array
                    items:
                      type: object
                      properties:
                        currency:
                          type: string
                          example: "BTC"
                          description: "Cryptocurrency symbol (BTC, ETH..)"
                        address:
                          type: string
                          example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                          description: "The target address that is associated with Payer"
                        website_id:
                          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
                          type: string
                          description: "Website ID whose webhook url will be used when sending payment related webhooks"
                        beneficiary_vasp_details:
                          type: object
                          description: Object with beneficiary details for depositing from another service. They might ask your customer for the following information when sending crypto to us to make sure the transfer complies with regulations.
                          properties:
                            beneficiary_name:
                              type: string
                              example: "John Smith"
                              description: 'Beneficiary Name'
                            beneficiary_vasp:
                              type: string
                              example: "VASP"
                              description: 'Virtual Asset Service Provider'
                            beneficiary_vasp_did:
                              type: string
                              example: "did:ethr:0x0000000000000000000000000000000000000000"
                              description: 'Virtual Asset Service Provider Decentralized Identifier'
                            address:
                              type: string
                              example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                              description: "Address for payment"
                        qr:
                          type: string
                          example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                          description: "String for QR code that includes cryptocurrency and address"
                        qr_img:
                          type: string
                          example: "https://api.forumpay.com/pay/qr/?d=38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                          description: "URL for QR code image download"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /AddPayerAddress/:
    post:
      tags:
        - Fixed Payment Address API
      summary: Add new payer address
      description: "Create new blockchain address for a provided payer ID or return existing one."
      operationId: addPayerAddress
      requestBody:
        content:
          application/x-www-form-urlencoded:
            schema:
              required:
                - payer_id
                - currency
                - payer_ip_address
                - payer_country
              properties:
                payer_id:
                  type: string
                  description: "Merchant-side payer identifier (max. 64 characters, allowed: 'A'-'Z', 'a'-'z', '0'-'9', '.', '_' and '-')"
                currency:
                  type: string
                  example: "BTC"
                  description: "Cryptocurrency symbol (BTC, ETH..)"
                payer_ip_address:
                  type: string
                  example: "1.1.1.1"
                  description: "The IP address associated with the payer"
                payer_country:
                  type: string
                  example: "XX"
                  description: "ISO 3166 alpha-2 code of either company headquarters or individual's current country of residence"
                website_id:
                  example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
                  type: string
                  description: "Website ID whose webhook url will be used when sending payment related webhooks"
                user:
                  example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
                  description: "Account ID of a Sub-Merchant you are calling API endpoint for."
                  type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      currency:
                        type: string
                        example: "BTC"
                        description: "Cryptocurrency symbol (BTC, ETH..)"
                      address:
                        type: string
                        example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                        description: "The target address that is associated with Payer"
                      website_id:
                        example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
                        type: string
                        description: "Website ID whose webhook url will be used when sending payment related webhooks"
                      beneficiary_vasp_details:
                        type: object
                        description: Object with beneficiary details for depositing from another service. They might ask your customer for the following information when sending crypto to us to make sure the transfer complies with regulations.
                        properties:
                          beneficiary_name:
                            type: string
                            example: "John Smith"
                            description: 'Beneficiary Name'
                          beneficiary_vasp:
                            type: string
                            example: "VASP"
                            description: 'Virtual Asset Service Provider'
                          beneficiary_vasp_did:
                            type: string
                            example: "did:ethr:0x0000000000000000000000000000000000000000"
                            description: 'Virtual Asset Service Provider Decentralized Identifier'
                          address:
                            type: string
                            example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                            description: "Address for payment"
                      qr:
                        type: string
                        example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                        description: "String for QR code that includes cryptocurrency and address"
                      qr_img:
                        type: string
                        example: "https://api.forumpay.com/pay/qr/?d=38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                        description: "URL for QR code image download"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  #SUBSCRIPTIONS API (BETA)
  /AddSubscriptionPlan/:
    post:
      tags:
        - Subscriptions API (BETA)
      summary: Add Subscription Plan (BETA)
      description: The AddSubscriptionPlan API call is used to add information about a subscription plan.
      operationId: addSubscriptionPlan
      requestBody:
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              required:
                  - name
                  - rebill_cycle
                  - rebill_amount
                  - rebill_currency
                  - auto_accept_underpayments
                  - auto_accept_overpayments
                  - auto_accept_late_payments
                  - auto_accept_other_currency
              properties:
                name:
                  type: string
                  example: "Service Monthly Plan"
                  description: "Name of the Subscription Plan"
                rebill_cycle:
                  type: integer
                  example: 30
                  description: "Rebill cycle in days"
                rebill_amount:
                  type: string
                  example: "9.99"
                  description: "Amount to be billed at the start and after every rebill_cycle days"
                rebill_currency:
                  type: string
                  example: "USD"
                  description: "Fiat currency (must be one of the supported invoice currencies)"
                support_email:
                  type: string
                  example: "support@your_domain.com"
                  description: "Your support email address, which will be included in email that we will send out to your subscriber, where they can reach you in case of any questions. If this data is not provided and you have a support email set up under your account, we will use that email."
                auto_accept_underpayments:
                  type: boolean
                  description: "Automatically modify invoice_amount and accept the subscription payment if paid amount is lower than requested"
                auto_accept_underpayments_percent:
                  type: string
                  description: "If auto_accept_underpayment setting is set, accept up to % less (in invoice_currency)"
                auto_accept_overpayments:
                  type: boolean
                  description: "Automatically modify invoice_amount and accept the subscription payment if paid amount is higher than requested"
                auto_accept_overpayments_percent:
                  type: string
                  description: "If auto_accept_overpayment setting is set, only accept up to % more (in invoice_currency) and leave the rest available for refund"
                auto_accept_late_payments:
                  type: boolean
                  description: "Automatically modify and accept the subscription payment if transaction was received late and either the paid amount is similar to requested or accepting it is allowed by the other `auto_accept_` conditions"
                auto_accept_other_currency:
                  type: boolean
                  description: "Automatically modify crypto currency on subscription payment and accept the payment if transaction was received for different crypto currency than `StartPayment` API was called with"
                user:
                  type: string
                  example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
                  description: "Account ID of a Sub-Merchant you are calling API endpoint for."
        required: true
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      id:
                        type: string
                        example: "12345678-1234-4321-8234-123412341234"
                        description: "Subscription Plan Id"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /UpdateSubscriptionPlan/:
    post:
      tags:
        - Subscriptions API (BETA)
      summary: Update Subscription Plan (BETA)
      description: The UpdateSubscriptionPlan API call is used to change information about a subscription plan.
      operationId: updateSubscriptionPlan
      requestBody:
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              required:
                  - id
                  - name
                  - rebill_cycle
                  - rebill_amount
                  - rebill_currency
                  - auto_accept_underpayments
                  - auto_accept_overpayments
                  - auto_accept_late_payments
                  - auto_accept_other_currency
              properties:
                id:
                  type: string
                  example: "12345678-1234-4321-8234-123412341234"
                  description: "Subscription Plan Id"
                name:
                  type: string
                  example: "Service Monthly Plan"
                  description: "Name of the Subscription Plan"
                rebill_cycle:
                  type: integer
                  example: 30
                  description: "Rebill cycle in days"
                rebill_amount:
                  type: string
                  example: "9.99"
                  description: "Amount to be billed at the start and after every rebill_cycle days"
                rebill_currency:
                  type: string
                  example: "USD"
                  description: "Fiat currency (must be one of the supported invoice currencies)"
                support_email:
                  type: string
                  example: "support@your_domain.com"
                  description: "Your support email address, which will be included in email that we will send out to your subscriber, where they can reach you in case of any questions. If this data is not provided and you have a support email set up under your account, we will use that email."
                auto_accept_underpayments:
                  type: boolean
                  description: "Automatically modify invoice_amount and accept the subscription payment if paid amount is lower than requested"
                auto_accept_underpayments_percent:
                  type: string
                  description: "If auto_accept_underpayment setting is set, accept up to % less (in invoice_currency)"
                auto_accept_overpayments:
                  type: boolean
                  description: "Automatically modify invoice_amount and accept the subscription payment if paid amount is higher than requested"
                auto_accept_overpayments_percent:
                  type: string
                  description: "If auto_accept_overpayment setting is set, only accept up to % more (in invoice_currency) and leave the rest available for refund"
                auto_accept_late_payments:
                  type: boolean
                  description: "Automatically modify and accept the subscription payment if transaction was received late and either the paid amount is similar to requested or accepting it is allowed by the other `auto_accept_` conditions"
                auto_accept_other_currency:
                  type: boolean
                  description: "Automatically modify crypto currency on subscription payment and accept the payment if transaction was received for different crypto currency than `StartPayment` API was called with"
                user:
                  type: string
                  example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
                  description: "Account ID of a Sub-Merchant you are calling API endpoint for."
        required: true
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      success:
                        type: boolean
                    example: true
                    description: "Indicates successful operation"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /GetSubscriptionPlan/:
    get:
      tags:
        - Subscriptions API (BETA)
      summary: Get Subscription Plan (BETA)
      description: The GetSubscriptionPlan API call is used to get information about a subscription plan.
      operationId: getSubscriptionPlan
      parameters:
        - name: id
          in: query
          example: "12345678-1234-4321-8234-123412341234"
          description: "Subscription Plan identifier"
          required: true
          schema:
            type: string
        - name: user
          in: query
          schema:
            type: string
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      id:
                        type: string
                        example: "12345678-1234-4321-8234-123412341234"
                        description: "Subscription Plan Id"
                      name:
                        type: string
                        example: "Service Monthly Plan"
                        description: "Name of the Subscription Plan"
                      rebill_cycle:
                        type: integer
                        example: 30
                        description: "Rebill cycle in days"
                      rebill_amount:
                        type: string
                        example: "9.99"
                        description: "Amount to be billed at the start and after every rebill_cycle days"
                      rebill_currency:
                        type: string
                        example: "USD"
                        description: "Fiat currency"
                      support_email:
                        type: string
                        example: "support@your_domain.com"
                        description: "Your support email address"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"

      security:
        - BasicAuth: []
  /GetSubscriptionPlans/:
    get:
      tags:
        - Subscriptions API (BETA)
      summary: Get Subscription Plans (BETA)
      description: The GetSubscriptionPlans API call is used to get information about all of the subscription plans.
      operationId: getSubscriptionPlans
      parameters:
        - name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: array
                    description: Array of Subscription Plan objects.
                    items:
                      title: Success
                      type: object
                      properties:
                        id:
                          type: string
                          example: "12345678-1234-4321-8234-123412341234"
                          description: "Subscription Plan Id"
                        name:
                          type: string
                          example: "Service Monthly Plan"
                          description: "Name of the Subscription Plan"
                        rebill_cycle:
                          type: integer
                          example: 30
                          description: "Rebill cycle in days"
                        rebill_amount:
                          type: string
                          example: "9.99"
                          description: "Amount to be billed at the start and after every rebill_cycle days"
                        rebill_currency:
                          type: string
                          example: "USD"
                          description: "Fiat currency"
                        support_email:
                          type: string
                          example: "support@your_domain.com"
                          description: "Your support email address"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"

      security:
        - BasicAuth: []
  /UpdateSubscription/:
    post:
      tags:
        - Subscriptions API (BETA)
      summary: Update Subscription (BETA)
      description: The UpdateSubscription API call is used to update subscriptions.
      operationId: updateSubscription
      requestBody:
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              required:
                  - subscription_id
                  - state
                  - block_renewal
              properties:
                subscription_id:
                  type: string
                  example: "1262078b-2c9b-4b42-89c6-b3af00f4bc94"
                  description: "Subscription ID"
                state:
                  type: string
                  example: "cancel"
                  description: "State to which you want set subscription to (valid options `terminated`, `cancelled`)."
                block_renewal:
                  type: boolean
                  example: false
                  description: "Boolean that toggles availability of subscription renewal."
                user:
                  type: string
                  example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
                  description: "Account ID of a Sub-Merchant you are calling API endpoint for."
        required: true
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      success:
                        type: boolean
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /GetSubscription/:
    get:
      tags:
        - Subscriptions API (BETA)
      summary: Get Subscription (BETA)
      description: The GetSubscription API call is used to check current state of subscription.
      operationId: GetSubscription
      parameters:
        - name: id
          in: query
          example: "12345678-1234-4321-8234-123412341234"
          description: "Subscription ID"
          required: true
          schema:
            type: string
        - name: user
          in: query
          schema:
            type: string
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      id:
                        type: string
                        example: "12345678-1234-4321-8234-123412341234"
                        description: "Subscription Id"
                      subscription_plan_id:
                        type: string
                        example: "55555678-1234-4321-8234-123412345555"
                        description: "Subscription Plan Id"
                      state:
                        type: string
                        example: "active"
                        description: "Current Subscription state"
                      blocked:
                        type: string
                        example: "1"
                        description: "Blocked state on subscription"
                      rebill_cycle:
                        type: integer
                        example: 30
                        description: "Rebill cycle in days"
                      last_rebill:
                        type: string
                        example: "2025-12-12 08:15"
                        description: "Date of last rebill"
                      next_rebill:
                        type: string
                        example: "2025-12-16 08:15"
                        description: "Date of next rebill"
                      active_until:
                        type: string
                        example: "2025-12-22 08:15"
                        description: "Date until subscription is considered to be active"
                      next_cycle_already_paid:
                        type: boolean
                        example: true
                        description: "Status of payment for next cycle (already paid or not)"
                      rebill_amount:
                        type: string
                        example: "9.99"
                        description: "Amount to be billed at the start and after every rebill_cycle days"
                      rebill_currency:
                        type: string
                        example: "USD"
                        description: "Fiat currency"
                      created_at:
                        type: string
                        example: "2025-12-12 08:15:36"
                        description: "Date when subscription was created"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"

      security:
        - BasicAuth: []
  /GetSubscriptions/:
    get:
      tags:
        - Subscriptions API (BETA)
      summary: Get Subscriptions (BETA)
      description: The GetSubscriptions API call is used to get information about all subscriptions.
      operationId: getSubscriptions
      parameters:
        - name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: array
                    description: Array of Subscription objects.
                    items:
                      title: Success
                      type: object
                      properties:
                        id:
                          type: string
                          example: "12345678-1234-4321-8234-123412341234"
                          description: "Subscription Id"
                        subscription_plan_id:
                          type: string
                          example: "55555678-1234-4321-8234-123412345555"
                          description: "Subscription Plan Id"
                        state:
                          type: string
                          example: "active"
                          description: "Current Subscription state"
                        blocked:
                          type: string
                          example: "1"
                          description: "Blocked state on subscription"
                        rebill_cycle:
                          type: integer
                          example: 30
                          description: "Rebill cycle in days"
                        last_rebill:
                          type: string
                          example: "2025-12-12 08:15"
                          description: "Date of last rebill"
                        next_rebill:
                          type: string
                          example: "2025-12-16 08:15"
                          description: "Date of next rebill"
                        active_until:
                          type: string
                          example: "2025-12-22 08:15"
                          description: "Date until subscription is considered to be active"
                        next_cycle_already_paid:
                          type: boolean
                          example: true
                          description: "Status of payment for next cycle (already paid or not)"
                        rebill_amount:
                          type: string
                          example: "9.99"
                          description: "Amount to be billed at the start and after every rebill_cycle days"
                        rebill_currency:
                          type: string
                          example: "USD"
                          description: "Fiat currency"
                        created_at:
                          type: string
                          example: "2025-12-12 08:15:36"
                          description: "Date when subscription was created"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"

      security:
        - BasicAuth: []
  #BUY API
  /GetBuyRate/:
    get:
      tags:
        - Buy API
      summary: Get Buy Rate
      description: The GetBuyRate API call is used to get buy rate information for the exchange of cryptocurrency to fiat currency.
      operationId: getBuyRate
      parameters:
        -
          name: pos_id
          in: query
          example: "POS1"
          description: "Point of service identification number for your reference (e.g. POS1, WEB1, ...) - max. 36 characters, allowed characters are: A-Za-z0-9._-"
          required: true
          schema:
            type: string
        -
          name: invoice_currency
          in: query
          example: "EUR"
          description: "Currency code for FIAT currency on invoice (EUR, USD..)"
          required: true
          schema:
            type: string
        -
          name: invoice_amount
          in: query
          example: "48.25"
          description: "Amount on invoice for FIAT currency"
          required: true
          schema:
            type: string
        -
          name: currency
          in: query
          example: "BTC"
          description: "Cryptocurrency symbol (BTC, ETH..) to exchange the fiat into"
          required: true
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      invoice_currency:
                        type: string
                        example: "EUR"
                        description: "Currency code for FIAT currency on invoice (EUR, USD..)"
                      invoice_amount:
                        type: string
                        example: "50.00"
                        description: "Amount on invoice for FIAT currency"
                      currency:
                        type: string
                        example: "BTC"
                        description: "Cryptocurrency symbol (BTC, ETH..) to exchange the fiat into"
                      wait_time:
                        type: string
                        example: "1 minutes"
                        description: "Expected time to confirm"
                      network_processing_fee:
                        type: string
                        example: "0.00016691"
                        description: "Amount needed to transfer cryptocurrency from merchant to exchange"
                      rate:
                        type: string
                        example: "37900.3221"
                        description: "Exchange rate"
                      amount_exchange:
                        type: string
                        example: "0.00131925"
                        description: "Amount to exchange to get value on the invoice"
                      amount:
                        type: string
                        example: "0.00115234"
                        description: "Total amount to pay"
                      payment_id:
                        type: string
                        example: "123e4567-e89b-12d3-a456-426614174000"
                        description: "Payment ID"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /StartBuyOrder/:
    get:
      tags:
        - Buy API
      summary: Start Buy Order
      description: The StartBuyOrder API call is used to initiate a buy order/purchase of cryptocurrency.
      operationId: startBuyOrder
      parameters:
        -
          name: pos_id
          in: query
          example: "POS1"
          description: "Point of service identification number for your reference (e.g. POS1, WEB1, ...) - max. 36 characters, allowed characters are: A-Za-z0-9._-"
          required: true
          schema:
            type: string
        -
          name: reference_no
          in: query
          example: "2023-00012"
          description: "Reference number for your record (e.g. invoice or order number)"
          schema:
            type: string
        -
          name: invoice_currency
          in: query
          example: "EUR"
          description: "Currency code for FIAT currency on invoice (EUR, USD..)"
          required: true
          schema:
            type: string
        -
          name: invoice_amount
          in: query
          example: "48.25"
          description: "Amount on invoice for FIAT currency"
          required: true
          schema:
            type: string
        -
          name: currency
          in: query
          example: "BTC"
          description: "Cryptocurrency symbol (BTC, ETH..) to exchange the fiat into"
          required: true
          schema:
            type: string
        -
          name: address
          in: query
          example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
          description: "The consumers wallet address for the crypto purchased"
          required: true
          schema:
            type: string
        -
          name: payment_id
          in: query
          example: "123e4567-e89b-12d3-a456-426614174000"
          description: "Payment ID received from GetBuyRate or StartBuyOrder"
          schema:
            type: string
        -
          name: payer_ip_address
          in: query
          example: "1.1.1.1"
          description: "The IP address associated with the payer"
          required: true
          schema:
            type: string
        -
          name: payer_id
          in: query
          description: "Merchant-side payer identifier (max. 64 characters, allowed: 'A'-'Z', 'a'-'z', '0'-'9', '.', '_' and '-')"
          required: true
          schema:
            type: string
        -
          name: payer_user_agent
          in: query
          example: "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/92.0.4515.159 Safari/537.36"
          description: "Payer's User-Agent when API is used for website payments integration"
          schema:
            type: string
        -
          name: require_kyt_for_confirmation
          in: query
          example: false
          description: "Require KYT check to succeed before confirming the payment (default false)"
          schema:
            type: boolean
        -
          name: website_id
          in: query
          description: "Website ID whose webhook url will be used when sending payment related webhooks"
          schema:
            type: string
        -
          name: network_processing_fee_paid_by
          in: query
          description: "Set who will pay for network processing fee. Available options: `recipient`, `merchant`. Default `recipient`."
          schema:
            type: string
        -
          name: payer_type
          in: query
          example: "individual"
          description: "Payer Type (valid values are 'company' and 'individual')"
          schema:
            type: string
        -
          name: payer_company
          in: query
          example: "Company Ltd"
          description: "Company Name (required when payer_type is 'company'; not allowed otherwise)"
          schema:
            type: string
        -
          name: payer_first_name
          in: query
          example: "John"
          description: "First Name (required when payer_type is 'individual'; not allowed otherwise)"
          schema:
            type: string
        -
          name: payer_last_name
          in: query
          example: "Smith"
          description: "Last Name (required when payer_type is 'individual'; not allowed otherwise)"
          schema:
            type: string
        -
          name: payer_email
          in: query
          example: "john@email.com"
          description: "The e-mail address associated with the payer"
          schema:
            type: string
        -
          name: payer_country
          in: query
          example: "XX"
          description: "ISO 3166 alpha-2 code of either company headquarters or individual's current country of residence (used only when payer_type is specified)"
          schema:
            type: string
        -
          name: payer_date_of_birth
          in: query
          example: "2001-12-31"
          description: "Date of Birth (allowed only when payer_type is 'individual')"
          schema:
            type: string
        -
          name: payer_country_of_birth
          in: query
          example: "XX"
          description: "ISO 3166 alpha-2 code of individual's country of birth (allowed only when payer_type is 'individual')"
          schema:
            type: string
        -
          name: payer_date_of_incorporation
          in: query
          example: "2001-12-31"
          description: "Date of Incorporation (allowed only when payer_type is 'company')"
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      reference_no:
                        type: string
                        example: "12-23-789"
                        description: "Reference number"
                      invoice_currency:
                        type: string
                        example: "EUR"
                        description: "Currency code for FIAT currency on invoice (EUR, USD..)"
                      invoice_amount:
                        type: string
                        example: "50.00"
                        description: "Amount on invoice for FIAT currency"
                      currency:
                        type: string
                        example: "BTC"
                        description: "Cryptocurrency symbol (BTC, ETH..) to exchange the fiat into"
                      wait_time:
                        type: string
                        example: "1 minutes"
                        description: "Expected time to confirm"
                      network_processing_fee:
                        type: string
                        example: "0.00016691"
                        description: "Amount needed to transfer cryptocurrency from merchant to exchange"
                      rate:
                        type: string
                        example: "37900.3221"
                        description: "Exchange rate"
                      amount_exchange:
                        type: string
                        example: "0.00131925"
                        description: "Amount to exchange to get value on the invoice"
                      amount:
                        type: string
                        example: "0.00115234"
                        description: "Total amount to pay"
                      payment_id:
                        type: string
                        example: "123e4567-e89b-12d3-a456-426614174000"
                        description: "Payment ID"
                      address:
                        type: string
                        example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                        description: "The consumers wallet address for the crypto purchased"
                      network_processing_fee_paid_by:
                        type: string
                        example: "recipient"
                        description: "Who pays network processing fee."
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /ConfirmBuyOrder/:
    get:
      tags:
        - Buy API
      summary:  Confirm Buy Order
      description: |
        The ConfirmBuyOrder API call is used to confirm that you have received fiat
        from the consumer. This step is required to complete the transaction and
        schedule a transaction to send crypto to the consumer's wallet address.
      operationId: confirmBuyOrder
      parameters:
        -
          name: pos_id
          in: query
          example: "POS1"
          description: "Point of service identification number for your reference (e.g. POS1, WEB1, ...) - max. 36 characters, allowed characters are: A-Za-z0-9._-"
          required: true
          schema:
            type: string
        -
          name: payment_id
          in: query
          example: "123e4567-e89b-12d3-a456-426614174000"
          description: "Payment ID received from GetBuyRate or StartBuyOrder"
          required: true
          schema:
            type: string
        -
          name: address
          in: query
          example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
          description: "The consumers wallet address for the crypto purchased"
          schema:
            type: string
        -
          name: skip_kyt_check
          in: query
          description: "Skip KYT check if it was required."
          schema:
            type: boolean
        -
          name: transfer_crypto_auth_type
          in: query
          example: "email_confirmation"
          description: "Optional. Valid types are `none` (default if not set) and `email_confirmation`. Option `none` does not require any additional confirmation. Option `email_confirmation` requires additional confirmation from Merchant's side (Buy Order won't be confirmed until additional confirmation is received). If `Can transfer crypto on Buy Orders` option is not enabled on API key, `email_confirmation` is required."
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      address:
                        type: string
                        example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                        description: "The consumers wallet address for the crypto purchased"
                      currency:
                        type: string
                        example: "BTC"
                        description: "Cryptocurrency symbol (BTC, ETH..) to exchange the fiat into"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /CheckBuyOrder/:
    get:
      tags:
        - Buy API
      summary:  Check Buy Order
      description: The CheckBuyOrder API call is used to check the status of a buy order.
      operationId: buyApiCheckPayment
      parameters:
        -
          name: pos_id
          in: query
          example: "POS1"
          description: "Point of service identification number for your reference (e.g. POS1, WEB1, ...) - max. 36 characters, allowed characters are: A-Za-z0-9._-"
          required: true
          schema:
            type: string
        -
          name: currency
          in: query
          example: "BTC"
          description: "Cryptocurrency symbol (BTC, ETH..) to exchange the fiat into"
          required: true
          schema:
            type: string
        -
          name: payment_id
          in: query
          example: "123e4567-e89b-12d3-a456-426614174000"
          description: "Payment ID received from GetBuyRate or StartBuyOrder"
          required: true
          schema:
            type: string
        -
          name: address
          in: query
          example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
          description: "The consumers wallet address for the crypto purchased"
          required: true
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      reference_no:
                        type: string
                        example: "12-23-789"
                        description: "Reference number"
                      inserted:
                        type: string
                        example: "2021-08-06 08:23:24"
                        description: "Date and time of the transaction"
                      invoice_currency:
                        type: string
                        example: "EUR"
                        description: "Currency code for FIAT currency on invoice (EUR, USD..)"
                      invoice_amount:
                        type: string
                        example: "50.00"
                        description: "Amount on invoice for FIAT currency"
                      type:
                        type: string
                        example: "Buy"
                        description: "Transaction type"
                      amount:
                        type: string
                        example: "0.00115234"
                        description: "Total amount to pay"
                      currency:
                        type: string
                        example: "BTC"
                        description: "Cryptocurrency symbol (BTC, ETH..) to exchange the fiat into"
                      confirmed:
                        type: boolean
                        example: true
                        description: "Is transaction successful and confirmed"
                      confirmed_time:
                        type: string
                        example: "2021-08-06 08:27:03"
                        description: "Time of confirmation"
                      status:
                        type: string
                        example: "Confirmed."
                        description: "Payment status description for user"
                      wait_time:
                        type: string
                        example: "1 minutes"
                        description: "Expected time to confirm"
                      transfer_crypto_status:
                        type: string
                        example: "pending"
                        description: |-
                            Transfer crypto status:

                            "confirmation by provider needed": waiting for service provider to allow this transfer to proceed (e.g. in case when limit on account is reached),

                            "pending": in the process of being transferred,

                            "error": there was a problem transferring funds,

                            "sent": successfully sent,

                            "confirmed in blockchain": transaction confirmed in blockchain.
                      transfer_crypto_date_scheduled:
                        type: string
                        example: "2021-08-06 08:27:37"
                        description: "Date when transfer crypto was scheduled"
                      transfer_crypto_date_blockchain_confirmed:
                        type: string
                        example: "2021-08-06 08:33:51"
                        description: "Date when transfer crypto was confirmed in blockchain"
                      transfer_crypto_transaction_id:
                        type: string
                        description: "Transfer crypto blockchain transaction id"
                      kyt_rating:
                        type: string
                        example: "lowRisk"
                        description: |-
                            Address Screening result, possible values are:
                            - `unknown`: unknown address,
                            - `lowRisk`: low risk alert and
                            - `highRisk`: high risk alert, use of such address is discouraged.

                            To simulate KYT response for different KYT ratings replace last x characters (length of response value) with actual KYT response value.
                            ```
                            ETH Example - low risk address:
                            Address: eth-1c36f2a8ee2b493aa355b4141c3b2583
                            Low risk address: eth-1c36f2a8ee2b493aa355b4141lowRisk
                            ```

                            ```
                            ETH Example - high risk address:
                            Address: eth-1c36f2a8ee2b493aa355b4141c3b2583
                            High risk address: eth-1c36f2a8ee2b493aa355b414highRisk
                            ```
                      kyt_details:
                        type: string
                        description: KYT check result details (contains additional information about address alerts if it was marked as highRisk). Serves only as additional information about alert and should not be used to determine status.
                      state:
                        type: string
                        example: "confirmed"
                        description: |
                            Payment states:<br>
                            "waiting", "processing", "pending_email_confirmation", "cancelled", "confirmed"<br><br>

                            KYT not required:<br>
                            waiting > cancelled<br>
                            waiting > confirmed<br><br>

                            KYT required:<br>
                            processing > waiting > cancelled<br>
                            processing > waiting > confirmed<br>
                            processing > blocked.
                      payer_id:
                        type: string
                        description: "Merchant-side payer identifier set for this transaction"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /CancelBuyOrder/:
    get:
      tags:
        - Buy API
      summary:  Cancel Buy Order
      description: You may call Cancel Payment to cancel any buy order. Orders can not be cancelled when the they are already confirmed.
      operationId: buyApiCancelPayment
      parameters:
        -
          name: pos_id
          in: query
          example: "POS1"
          description: "Point of service identification number for your reference (e.g. POS1, WEB1, ...) - max. 36 characters, allowed characters are: A-Za-z0-9._-"
          required: true
          schema:
            type: string
        -
          name: currency
          in: query
          example: "BTC"
          description: "Cryptocurrency symbol (BTC, ETH..) to exchange the fiat into"
          required: true
          schema:
            type: string
        -
          name: payment_id
          in: query
          example: "123e4567-e89b-12d3-a456-426614174000"
          description: "Payment ID received from GetBuyRate or StartBuyOrder"
          required: true
          schema:
            type: string
        -
          name: address
          in: query
          example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
          description: "The consumers wallet address for the crypto purchased"
          required: true
          schema:
            type: string
        -
          name: reason
          in: query
          example: "other"
          description: |
            Consumer's reason for buy order cancellation
            (choices: qr_code_problem, no_wallet, curious, bad_rate,
            other)
          schema:
            type: string
        -
          name: comment
          in: query
          example: "test"
          description: "Additional comment for cancellation reason"
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      cancelled:
                        type: boolean
                        example: true
                        description: "Is cancellation successful"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /GetBalanceForBuyOrder/:
    get:
      tags:
        - Buy API
      summary:  Get balance for Buy Order
      description: The GetBalanceForBuyOrder API call is used to get maximum available FIAT amount for Buy Orders.
      operationId: getBalanceForBuyOrder
      parameters:
        -
          name: currency
          in: query
          example: "BTC"
          description: "Cryptocurrency symbol (BTC, ETH..) to exchange the fiat into"
          required: false
          schema:
            type: string
        -
          name: invoice_currency
          in: query
          example: "EUR"
          description: "Currency code for FIAT currency on invoice (EUR, USD..)"
          required: false
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      currency:
                        type: string
                        example: "EUR"
                        description: "Currency code for FIAT currency on invoice (EUR, USD..)"
                      amount:
                        type: string
                        example: "1234.56"
                        description: "Max available amount to be used on Buy Orders."
                      remaining_daily_limit:
                        type: string
                        example: "2345.67"
                        description: "Remaining daily limit."
                      transaction_limit:
                        type: string
                        example: "1500.00"
                        description: "Limit per transaction."
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  #CONSUMER KYC API
  /RequestKyc/:
    post:
      tags:
        - Consumer KYC API
      summary:  Request KYC
      description: |-
        Initiate the process of KYC so that consumer can receive KYC PIN needed on StartPayment. When PIN is required and consumer is KYC verified only first request needs to be successfully validated with PIN. Subsequent requests do not require the PIN.<br>
      operationId: requestKyc
      requestBody:
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              required:
                - email
              properties:
                email:
                  type: string
                  example: "john.doe@example.org"
                  description: "The email address associated with payer."
                skip_pin_authentication:
                  type: boolean
                  example: true
                  description: "Once the initial payment with PIN authentication is successfully started, the PIN will not be required for subsequent requests using the same email address. Therefore, you can omit sending the PIN email if the consumer has already been authenticated using this parameter. However, if the consumer has not yet completed verification, email with a PIN will still be sent."
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      status:
                        type: string
                        example: "OK"
                        description: "Status of KYC request"
                      email_status:
                        type: string
                        example: "email_sent"
                        description: "Status of sending email (`email_sent`, `email_not_sent`, `email_already_sent`). Can indicate status of 2 different emails. Until KYC is confirmed, it indicates status of email with access secret (valid for 2 hours) after that indicates status of email with access PIN (valid for 15 minutes). If request is called inside valid timeframe a response with status `email_already_sent` is returned."
                      last_email_sent_at:
                        type: string
                        example: 2024-10-15 10:15:10
                        description: Date and time of last sent email.
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  #PAYER API
  /AddPayer/:
    post:
      tags:
        - Payer API
      summary: Add Payer
      description: The AddPayer API call is used to add or overwrite information about a payer.
      operationId: addPayer
      requestBody:
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              required:
                  - payer_type
                  - payer_id
              properties:
                payer_id:
                  type: string
                  example: "Payer-123"
                  description: "Payer identifier"
                payer_type:
                  type: string
                  example: "individual"
                  description: "Payer type (valid values are 'company' and 'individual')"
                company:
                  type: string
                  example: "Company Ltd"
                  description: "Company Name (required for company)"
                first_name:
                  type: string
                  example: "John"
                  description: "First Name (required for individual)"
                last_name:
                  type: string
                  example: "Smith"
                  description: "Last Name (required for individual)"
                country:
                  type: string
                  example: "XX"
                  description: "ISO 3166 alpha-2 code of either company headquarters or individual's current country of residence"
                email:
                  type: string
                  format: email
                  example: "john.doe@example.org"
                  description: "Email Address"
                date_of_birth:
                  type: string
                  format: date
                  example: "2001-12-31"
                  description: "Date of Birth (only for individual)"
                country_of_birth:
                  type: string
                  example: "XX"
                  description: "ISO 3166 alpha-2 code of individual's country of birth (only for individual)"
                date_of_incorporation:
                  type: string
                  format: date
                  example: "2001-12-31"
                  description: "Date of Incorporation (only for company)"
                user:
                  type: string
                  example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
                  description: "Account ID of a Sub-Merchant you are calling API endpoint for."
        required: true
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      success:
                        type: boolean
                        example: true
                        description: "Is operation successful"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /GetPayer/:
    get:
      tags:
        - Payer API
      summary: Get Payer
      description: Returns details about a payer.
      operationId: getPayer
      parameters:
        -
          name: payer_id
          in: query
          example: "Payer-123"
          description: "Payer identifier"
          required: true
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      payer_id:
                        type: string
                        example: "Payer-123"
                        description: "Payer identifier"
                      payer_type:
                        type: string
                        example: "individual"
                        description: "Payer type ('company' or 'individual')"
                      company:
                        type: string
                        example: "Company Ltd"
                        description: "Company Name (for company)"
                      first_name:
                        type: string
                        example: "John"
                        description: "First Name (for individual)"
                      last_name:
                        type: string
                        example: "Smith"
                        description: "Last Name (for individual)"
                      country:
                        type: string
                        example: "XX"
                        description: "ISO 3166 alpha-2 code of either company headquarters or individual's current country of residence"
                      email:
                        type: string
                        format: email
                        example: "john.doe@example.org"
                        description: "Email Address"
                      date_of_birth:
                        type: string
                        format: date
                        example: "2001-12-31"
                        description: "Date of Birth (for individual)"
                      country_of_birth:
                        type: string
                        example: "XX"
                        description: "ISO 3166 alpha-2 code of individual's country of birth (for individual)"
                      date_of_incorporation:
                        type: string
                        format: date
                        example: "2001-12-31"
                        description: "Date of Incorporation (for company)"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /GetPayers/:
    get:
      tags:
        - Payer API
      summary: Get Payers
      description: Returns a list of known payers sorted by last update time (descending). Only the first 10000 records are returned.
      operationId: getPayers
      parameters:
        - name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: array
                    items:
                      type: object
                      properties:
                        payer_id:
                          type: string
                          example: "Payer-123"
                          description: "Payer identifier"
                        payer_type:
                          type: string
                          example: "individual"
                          description: "Payer type ('company' or 'individual')"
                        company:
                          type: string
                          example: "Company Ltd"
                          description: "Company Name (for company)"
                        first_name:
                          type: string
                          example: "John"
                          description: "First Name (for individual)"
                        last_name:
                          type: string
                          example: "Smith"
                          description: "Last Name (for individual)"
                        country:
                          type: string
                          example: "XX"
                          description: "ISO 3166 alpha-2 code of either company headquarters or individual's current country of residence"
                        email:
                          type: string
                          format: email
                          example: "john.doe@example.org"
                          description: "Email Address"
                        date_of_birth:
                          type: string
                          format: date
                          example: "2001-12-31"
                          description: "Date of Birth (for individual)"
                        country_of_birth:
                          type: string
                          example: "XX"
                          description: "ISO 3166 alpha-2 code of individual's country of birth (for individual)"
                        date_of_incorporation:
                          type: string
                          format: date
                          example: "2001-12-31"
                          description: "Date of Incorporation (for company)"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  #WALLET API
  /GetBalance/:
    get:
      tags:
        - Wallet API
      summary: Get Balance
      description: The GetBalance API call is used to get details about all wallets related to a user.
      operationId: getBalance
      parameters:
        - name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: array
                    items:
                      type: object
                      properties:
                        address:
                          type: string
                          example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                          description: "Blockchain address"
                        currency:
                          type: string
                          example: "BTC"
                          description: "Cryptocurrency symbol (BTC, ETH..)"
                        balance:
                          type: string
                          example: "0.21164052"
                          description: "Current balance on wallet"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /GetPayout/:
    get:
      tags:
        - Wallet API
      summary: Get Payout
      description: |
        The GetPayout API call is used to get details about payout. Requires id
        parameter received from /StartPayout/ or
        /StartMassPayout/ API call.
      operationId: getPayout
      parameters:
        -
          name: id
          in: query
          example: "a6425185-7ad9-4bb5-b82c-6ca2456b02cc"
          description: "ID of the payout return from /StartPayout or /StartMassPayout endpoint."
          required: true
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      id:
                        type: string
                        example: "27846ac7-9f56-4b28-a524-dc5d6fd29a01"
                        description: "Payout ID."
                      inserted:
                        type: string
                        example: "2021-09-22 10:36:06"
                        description: "Date and time of the payout creation"
                      fee_type:
                        type: string
                        example: "fixed_in"
                        description: "Fee type: fixed_in (send amount specified / receive amount specified minus fee) or fixed_out (send amount specified plus fee / receive amount specified)."
                      network_fee_speed:
                        type: string
                        example: "fast"
                        description: Fee used for transactions. Transactions with "fast" fees get prioritized by nodes.
                      date_scheduled:
                        type: string
                        example: "2021-09-22 9:46:12"
                        description: "Date and time when the payout was scheduled"
                      date_cancelled:
                        type: string
                        example: null
                        description: "Date and time when the payout was cancelled"
                      status:
                        type: string
                        example: "pending confirmation"
                        description: "Payout status description (pending confirmation, scheduled, cancelled)"
                      transactions:
                        type: array
                        items:
                          type: object
                          properties:
                            currency:
                              type: string
                              example: "BTC"
                              description: "Cryptocurrency symbol (BTC, ETH..)"
                            address:
                              type: string
                              example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                              description: "The target address that should receive the amount"
                            payer_id:
                              type: string
                              example: "Payer-123"
                              description: "Payee Id set for this transaction"
                            amount:
                              type: string
                              example: "0.014"
                              description: "Total amount to send"
                            approx_invoice_amount:
                              type: string
                              example: "100.00"
                              description: "The requested FIAT amount"
                            invoice_currency:
                              type: string
                              example: "USD"
                              description: "Currency of the requested FIAT amount"
                            txid:
                              type: string
                              nullable : true
                              example: "662a8f5110f00fa0d94df80f52c5cbd2fe4b0fabee74a988fc7db9b74983e884"
                              description: "Transaction Id, can also be null"
                            reference_no:
                              type: string
                              example: "12-23-456"
                              description: "Optional reference number for your record (e.g. invoice or order number), can also be null"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /GetPayouts/:
    get:
      tags:
        - Wallet API
      summary: Get Payouts
      description: The GetPayouts API call is used to get details about already created payouts.
      operationId: getPayouts
      parameters:
        -
          name: limit
          in: query
          example: 20
          description: "Limit how many payouts to return (default 20, max 200)"
          schema:
            type: integer
        -
          name: offset
          in: query
          example: 0
          description: "How many payouts to skip (default 0)"
          schema:
            type: integer
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: array
                    items:
                      type: object
                      properties:
                        id:
                          type: string
                          example: "27846ac7-9f56-4b28-a524-dc5d6fd29a01"
                          description: "Payout ID."
                        inserted:
                          type: string
                          example: "2021-09-22 10:36:06"
                          description: "Date and time of the payout creation"
                        fee_type:
                          type: string
                          example: "fixed_in"
                          description: "Fee type: fixed_in (send amount specified / receive amount specified minus fee) or fixed_out (send amount specified plus fee / receive amount specified)."
                        network_fee_speed:
                          type: string
                          example: "fast"
                          description: Fee used for transactions. Transactions with "fast" fees get prioritized by nodes.
                        date_scheduled:
                          type: string
                          example: "2021-09-22 9:46:12"
                          description: "Date and time when the payout was scheduled"
                        date_cancelled:
                          type: string
                          example: null
                          description: "Date and time when the payout was cancelled"
                        status:
                          type: string
                          example: "pending confirmation"
                          description: "Payout status description (pending confirmation, scheduled, cancelled)"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /StartPayout/:
    get:
      tags:
        - Wallet API
      summary: Start Payout
      description: |
        Start new payout to address. **NOTE:** You must call ConfirmPayout after this to schedule and send the payout.

      operationId: startPayout
      parameters:
        -
          name: currency
          in: query
          example: "BTC"
          description: "Cryptocurrency symbol (BTC, ETH..)"
          required: true
          schema:
            type: string
        -
          name: address
          in: query
          example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
          description: "The target address that should receive the amount"
          required: true
          schema:
            type: string
        -
          name: payer_id
          in: query
          example: "Payer-123"
          description: "Payee Id when sending payout to your customer (leave empty when sending to wallet owned by you)"
          required: false
          schema:
            type: string
        -
          name: amount
          in: query
          example: "0.02"
          description: "Amount of the currency that should be sent. Required unless approx_invoice_amount and invoice_currency are specified instead."
          required: false
          schema:
            type: string
        -
          name: approx_invoice_amount
          in: query
          example: "100.0"
          description: "Optional way to specify amount in FIAT currency instead of crypto (if used then amount field must be omitted). Crypto amount is calculated during the call to StartPayout."
          required: false
          schema:
            type: string
        -
          name: invoice_currency
          in: query
          example: "EUR"
          description: "Currency code for FIAT currency used by approx_invoice_amount."
          required: false
          schema:
            type: string
        -
          name: fee_type
          in: query
          example: "fixed_in"
          description: "Fee type: fixed_in (send amount specified / receive amount specified minus fee) or fixed_out (send amount specified plus fee / receive amount specified)."
          required: true
          schema:
            type: string
        -
          name: network_fee_speed
          in: query
          example: "fast"
          description: Fee used for transactions. Transactions with "fast" fees get prioritized by nodes. Possible values (standard, fast).
          schema:
            type: string
        -
          name: reference_no
          in: query
          example: "12-23-456"
          description: "Optional reference number for your record (e.g. invoice or order number), can also be null"
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      id:
                        type: string
                        example: "27846ac7-9f56-4b28-a524-dc5d6fd29a01"
                        description: "Payout ID."
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /StartMassPayout/:
    post:
      tags:
        - Wallet API
      summary: Start Mass Payout
      description: |
        Start new payout to multiple addresses.

        Requires a json element with fee_type, network_fee_speed and transactions in the body with a list of all out addresses.

      operationId: startMassPayout
      requestBody:
        content:
          application/json:
            schema:
              type: object
              required:
                - fee_type
                - transactions
              properties:
                fee_type:
                  type: string
                  example: "fixed_in"
                  description: "Fee type: fixed_in (send amount specified / receive amount specified minus fee) or fixed_out (send amount specified plus fee / receive amount specified)."
                network_fee_speed:
                  type: string
                  example: "fast"
                  description: Fee used for transactions. Transactions with "fast" fees get prioritized by nodes.
                transactions:
                  description: |-
                    Contains a list of payout transactions to be performed.
                  example:
                  type: array
                  items:
                    type: object
                    required:
                      - currency
                      - address
                    properties:
                      currency:
                        type: string
                        example: "BTC"
                        description: "Cryptocurrency symbol (BTC, ETH..)"
                      address:
                        type: string
                        example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                        description: "The target address that should receive the amount"
                      payer_id:
                        type: string
                        example: "Payer-123"
                        description: "Payee Id when sending payout to your customer (leave empty when sending to wallet owned by you)"
                      amount:
                        type: string
                        example: "0.014"
                        description: "Total amount to send (required unless approx_invoice_amount and invoice_currency are used instead)"
                      approx_invoice_amount:
                        type: string
                        example: "100.0"
                        description: "Optional: amount to send in FIAT currency"
                      invoice_currency:
                        type: string
                        example: "USD"
                        description: "FIAT currency used by approx_invoice_amount"
                      reference_no:
                        type: string
                        example: "12-23-456"
                        description: "Optional reference number for your record (e.g. invoice or order number), can also be null"
                user:
                  example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
                  description: "Account ID of a Sub-Merchant you are calling API endpoint for."
                  type: string
        required: true
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      id:
                        type: string
                        example: "27846ac7-9f56-4b28-a524-dc5d6fd29a01"
                        description: "Payout ID."
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"

      security:
        - BasicAuth: []
  /ConfirmPayout/:
    get:
      tags:
        - Wallet API
      summary: Confirm Payout
      description: |
        The ConfirmPayout API call is used to confirm payout with ID received
        from /StartPayout/ or /StartMassPayout/ API call.
        Returns wait time.
      operationId: confirmPayout
      parameters:
        -
          name: id
          in: query
          example: "a6425185-7ad9-4bb5-b82c-6ca2456b02cc"
          description: "ID of the payout return from /StartPayout or /StartMassPayout endpoint."
          required: true
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      confirmed:
                        type: boolean
                        example: true
                        description: "Is confirmation successful (true/false)"
                      date_scheduled:
                        type: string
                        example: "2021-09-22 9:46:12"
                        description: "Date and time when the payout was scheduled"
                      wait_time:
                        type: string
                        example: "1 minutes"
                        description: "Expected time to confirm"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /CancelPayout/:
    get:
      tags:
        - Wallet API
      summary: Cancel Payout
      description: |
        The CancelPayout API call is used to cancel payout with ID received from
        /StartPayout/ or /StartMassPayout/ API call.
        Confirmed payouts can't be cancelled.
      operationId: cancelPayout
      parameters:
        -
          name: id
          in: query
          example: "a6425185-7ad9-4bb5-b82c-6ca2456b02cc"
          description: "ID of the payout return from /StartPayout or /StartMassPayout endpoint."
          required: true
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      cancelled:
                        type: boolean
                        example: true
                        description: "Is cancellation successful (true/false)"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  #SUBMERCHANT API
  /AddUser/:
    post:
      tags:
        - Sub-Merchant API
      summary: Add Sub-Merchant
      description: Creates a new sub-merchant.
      operationId: addUser
      requestBody:
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              required:
                - email
                - country
              properties:
                account_type:
                  type: string
                  example: "individual"
                  description: Type of sub-merchant - allowed values are `individual` and `company`. Defaults to `company` if empty
                first_name:
                  type: string
                  example: "John"
                  description: First name
                last_name:
                  type: string
                  example: "Doe"
                  description: "Last name"
                email:
                  type: string
                  example: "john.doe@example.org"
                  description: "E-mail address"
                company:
                  type: string
                  example: "ACME"
                  description: Company name. Required if account_type is `company`
                nationality:
                  type: string
                  example: "XX"
                  description: "ISO 3166 alpha-2 code of individual's nationality (only applicable if account_type is 'individual')"
                country:
                  type: string
                  example: "XX"
                  description: "ISO 3166 alpha-2 code of either company headquarters or individual's current country of residence"
        required: true
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      user:
                        type: string
                        example: "11111111-2222-3333-4444-555555555555"
                        description: User ID
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"

      security:
        - BasicAuth: []
  /GetUser/:
    get:
      tags:
        - Sub-Merchant API
      summary: Get Sub-Merchant
      description: Returns specified sub-merchant data.
      operationId: getUser
      parameters:
        -
          name: user
          in: query
          example: "11111111-2222-3333-4444-555555555555"
          description: "User ID"
          required: true
          schema:
            type: string
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      user:
                        type: string
                        example: "11111111-2222-3333-4444-555555555555"
                        description: User ID
                      email:
                        type: string
                        example: "john.doe@example.org"
                        description: "E-mail address"
                      state:
                        type: string
                        example: "kyc_needed"
                        description: State of user account - possible values are "kyc_needed", "kyc_verification_pending", "verification_pending", "activation_pending", "active_wo_settlement", "active", "declined"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"

      security:
        - BasicAuth: []
  /GetUsers/:
    get:
      tags:
        - Sub-Merchant API
      summary: Get Sub-Merchants
      description: Returns a list of sub-merchants
      operationId: getUsers
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: array
                    items:
                      type: object
                      properties:
                        user:
                          type: string
                          example: "11111111-2222-3333-4444-555555555555"
                          description: User ID
                        email:
                          type: string
                          example: "john.doe@example.org"
                          description: "E-mail address"
                        state:
                          type: string
                          example: "kyc_needed"
                          description: State of user account - possible values are "kyc_needed", "kyc_verification_pending", "verification_pending", "activation_pending", "active_wo_settlement", "active", "declined"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"

      security:
        - BasicAuth: []
  /SetUserFee/:
    get:
      tags:
        - Sub-Merchant API
      summary: Set Sub-Merchant Fee
      description: Sets the fee percentage for a sub-merchant. Fee can be set after a sub-merchant completes activation state=`active` .
      operationId: setUserFee
      parameters:
        -
          name: user
          in: query
          example: "11111111-2222-3333-4444-555555555555"
          description: "User ID"
          required: true
          schema:
            type: string
        -
          name: fee
          in: query
          example: "1.3"
          description: Fee percent charged to merchant
          required: true
          schema:
            type: string
        -
          name: fee_without_conversion
          in: query
          example: "1.3"
          description: Fee percent charged to merchant (without conversion). If not set it will be equal to fee
          schema:
            type: string
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      success:
                        type: string
                        example: true
                        description: "Is operation successful"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"

      security:
        - BasicAuth: []
  /SetUserPayoutMethod/:
    post:
      tags:
        - Sub-Merchant API
      summary: Set Sub-Merchant settlement method
      description: Sets the settle method and details for a sub-merchant.
      operationId: setUserPayoutMethod
      parameters:
        -
          name: user
          in: query
          example: "11111111-2222-3333-4444-555555555555"
          description: "User ID"
          required: true
          schema:
            type: string
      requestBody:
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              required:
                  - payout_method
              properties:
                payout_method:
                  type: string
                  example: "swift"
                  description: Settle method - one of 'sepa', 'swift', 'ach' or 'blockchain'
                sepa_iban:
                  type: string
                  description: Required for SEPA settle method - IBAN account number
                sepa_bank_name:
                  type: string
                  description: Required for SEPA settle method - bank name
                swift_account:
                  type: string
                  example: "XX123450000054321"
                  description: Required for SWIFT settle method - bank account number
                swift_bank_name:
                  type: string
                  example: "My%20Bank"
                  description: Required for SWIFT settle method - bank name
                swift_bank_address:
                  type: string
                  example: "Main"
                  description: Required for SWIFT settle method - bank address
                swift_intermediary_bank_name:
                  type: string
                  description: For SWIFT settle method - intermediary bank name
                swift_intermediary_bank_address:
                  type: string
                  description: For SWIFT settle method - intermediary bank address
                swift_bic:
                  type: string
                  example: "AAAABBCCDDD"
                  description: Required for SWIFT settle method - SWIFT / BIC number
                swift_ach_routing:
                  type: string
                  example: "12345678"
                  description: Required for SWIFT settle method - routing / ABA number
                swift_account_type:
                  type: string
                  example: "savings"
                  description: For SWIFT settle method - account type ('current', 'checking' or 'savings')
                ach_account:
                  type: string
                  example: ""
                  description: Required for ACH settle method - bank account number
                ach_routing:
                  type: string
                  example: ""
                  description: Required for ACH settle method - routing / ABA number
                ach_account_type:
                  type: string
                  example: ""
                  description: Required for ACH settle method - account type ('checking' or 'savings')
                payout_blockchain_address:
                  type: string
                  example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                  description: Required for BLOCKCHAIN Settle method - wallet address
                payout_blockchain_address_currency:
                  type: string
                  example: "USDT"
                  description: Required for BLOCKCHAIN Settle method - crypto currency for payout
                payout_blockchain_address_fee_currency_target_amount:
                  type: string
                  example: "1000.00"
                  description: For BLOCKCHAIN Settle method - fee currency target balance on payout address
        required: true
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      success:
                        type: string
                        example: true
                        description: "Is operation successful"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"

      security:
        - BasicAuth: []
  /LoginUser/:
    get:
      tags:
        - Sub-Merchant API
      summary: Login Sub-Merchant
      description: |-
        LoginUser returns a URL which can be used to automatically authenticate the sub-merchant. When the sub-
        merchant visits the returned sso_url in their browser, they will be automatically authenticated and redirected to
        target_path.<br><br>


        Ask Sub-Merchant to fill a KYC<br>
        LoginUser can be used to generate a link to ask user for a KYC. It returns a URL which will automatically authenticate the sub-merchant and redirect them to KYC form.<br>
        Example: ?user=11111111-2222-3333-4444-555555555555&target_path=userPaymentGateway.kyc<br><br>

        Example for KYC link without menus: ?user=11111111-2222-3333-4444-555555555555&target_path=userPaymentGateway.kyc%3Ftmpl%3Dmin
      operationId: loginUser
      parameters:
        -
          name: user
          in: query
          example: "11111111-2222-3333-4444-555555555555"
          description: "User ID"
          required: true
          schema:
            type: string
        -
          name: target_path
          in: query
          example: "user.profile"
          description: "Target path"
          schema:
            type: string
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      sso_url:
                        type: string
                        example: "https://api.forumpay.com/pay/v2/sso_login?tmpl=min&token=..."
                        description: "URL that will authenticate the sub-merchant and perform redirection to the specified target URL; valid for only 5 seconds"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"

      security:
        - BasicAuth: []
  #SUBACCOUNT API
  /AddSubAccount/:
    post:
      tags:
        - Sub Accounts API
      summary: Add Sub Account
      description: Creates a new Sub Account.
      operationId: addSubUser
      requestBody:
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              required:
                  - company
                  - fee
                  - kyc_confirmed_by_merchant
              properties:
                company:
                  type: string
                  example: "ACME"
                  description: "Company name"
                fee:
                  example: "2.30"
                  description: Processing fee charged to Sub Account
                  type: string
                payer_markup:
                  example: "1.20"
                  description: Processing fee charged to Payer by Merchant (values above 10% need compliance approval)
                  type: string
                kyc_confirmed_by_merchant:
                  type: string
                  example: "1"
                  description: "Was KYC confirmed by you (Master Merchant). Must be confirmed"
                url:
                  type: string
                  example: "https://example.com"
                  description: URL address
                external_id:
                  type: integer
                  example: 6546
                  description: "External ID"
        required: true
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      sid:
                        type: string
                        example: 11111111-2222-3333-4444-555555555555
                        description: "ID of created or updated sub account"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /UpdateSubAccount/:
    post:
      tags:
        - Sub Accounts API
      summary: Update Sub Account
      description: Updates Sub Account.
      operationId: updateSubAccount
      requestBody:
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              required:
                - sid
              properties:
                sid:
                  type: string
                  description: "Sub Account ID"
                company:
                  type: string
                  example: "ACME"
                  description: "Company name"
                fee:
                  example: "2.30"
                  description: Processing fee charged to Sub Account
                  type: string
                payer_markup:
                  example: "1.20"
                  description: Processing fee charged to Payer by Merchant (values above 10% need compliance approval)
                  type: string
                url:
                  type: string
                  example: "https://example.com"
                  description: URL address
                external_id:
                  type: integer
                  example: 6546
                  description: "External ID"
        required: true
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      updated:
                        type: string
                        example: true
                        description: "Indicates successful update operation"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /GetSubAccount/:
    get:
      tags:
        - Sub Accounts API
      summary: Get Sub Account
      description: Returns details about requested Sub Account.
      operationId: getSubAccount
      parameters:
        -
          name: sid
          in: query
          description: "Sub Account ID"
          example: "11111111-2222-3333-4444-555555555555"
          required: true
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      company:
                        type: string
                        example: "ACME"
                        description: "Company name"
                      master_merchant_user:
                        type: string
                        example: "11111111-7777-3333-1111-555555555555"
                        description: "Master merchant user"
                      external_id:
                        type: integer
                        example: 6546
                        description: "External ID"
                      fee:
                        type: integer
                        example: 20
                        description: Processing fee charged to Sub Account (informational only)
                      url:
                        type: string
                        example: "https://www.example.com"
                        description: URL address
                      kyc_confirmed_by_merchant:
                        type: string
                        example: "1"
                        description: "Was KYC confirmed by you (Master Merchant). Must be confirmed"
                      active:
                        type: string
                        example: "1"
                        description: Active
                      locked:
                        type: string
                        example: "0"
                        description: "Locked status. If locked, editing is disabled"
                      inserted:
                        type: string
                        example: "2020-03-27 11:00:00"
                        description: "Inserted Date"
                      sid:
                        type: string
                        example: 11111111-2222-3333-4444-555555555555
                        description: "ID of created or updated sub account"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /GetSubAccounts/:
    get:
      tags:
        - Sub Accounts API
      summary: Get Sub Accounts
      description: Returns details about all Master Merchant Sub Accounts.
      operationId: getSubAccounts
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: array
                    items:
                      type: object
                      properties:
                        company:
                          type: string
                          example: "ACME"
                          description: "Company name"
                        master_merchant_user:
                          type: string
                          example: "11111111-7777-3333-1111-555555555555"
                          description: "Master merchant user"
                        external_id:
                          type: integer
                          example: 6546
                          description: "External ID"
                        fee:
                          type: integer
                          example: 20
                          description: Processing fee charged to Sub Account (informational only)
                        url:
                          type: string
                          example: "https://www.example.com"
                          description: URL address
                        kyc_confirmed_by_merchant:
                          type: string
                          example: "1"
                          description: "Was KYC confirmed by you (Master Merchant). Must be confirmed"
                        active:
                          type: string
                          example: "1"
                          description: Active
                        locked:
                          type: string
                          example: "0"
                          description: "Locked status. If locked, editing is disabled"
                        inserted:
                          type: string
                          example: "2020-03-27 11:00:00"
                          description: "Inserted Date"
                        sid:
                          type: string
                          example: 11111111-2222-3333-4444-555555555555
                          description: "ID of created or updated sub account"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  #WEBSITES
  /GetWebsites/:
    get:
      tags:
        - Websites
      summary: Get Websites
      description: Returns websites - you can define custom webhook for each of your websites.
      operationId: getWebsites
      parameters:
        - name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        '200':
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: array
                    items:
                      type: object
                      properties:
                        id:
                          type: string
                          example: "27846ac7-9f56-4b28-a524-dc5d6fd29a01"
                          description: "Website id"
                        label:
                          type: string
                          example: "website label"
                          description: "Website label"
                        website_url:
                          type: string
                          example: "https://www.example.org"
                          description: "Website url"
                        redirect_url_on_confirm:
                          type: string
                          example: "https://www.example.org/redirect-confirm"
                          description: "Redirect URL when order is confirmed on widget"
                        redirect_url_on_cancel:
                          type: string
                          example: "https://www.example.org/redirect-cancel"
                          description: "Redirect URL when order is canceled on widget"
                        webhook_url:
                          type: string
                          example: "https://www.example.org"
                          description: "Webhook url"
                        active:
                          type: boolean
                          example: true
                          description: "Is website active (true/false)"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"

      security:
        - BasicAuth: []
  #ADDRESS SCORE API (BETA)
  /RequestAddressScore/:
    get:
      tags:
        - Address Score API (BETA)
      summary: Request Address Score (BETA)
      description: The RequestAddressScore API call is used to initiate an address score check. After that, you need to call GetAddressScore to get a response. Requesting for individual address score can be called every 86400 seconds.
      operationId: requestAddressScore
      parameters:
        -
          name: currency
          in: query
          example: "BTC"
          description: "Cryptocurrency symbol (BTC, ETH..) to get address score for"
          required: true
          schema:
            type: string
        -
          name: address
          in: query
          example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
          description: "The wallet address requested to get address score for"
          required: true
          schema:
            type: string
        -
          name: webhook_url
          in: query
          example: "https://www.example.org"
          description: "Webhook URL on which you want to receive webhook when Address Score reports is processed."
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      id:
                        type: string
                        example: "27846ac7-9f56-4b28-a524-dc5d6fd29a01"
                        description: "Address Score Id"
                      address:
                        type: string
                        example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                        description: "The wallet address requested to get address score for"
                      currency:
                        type: string
                        example: "BTC"
                        description: "Cryptocurrency symbol (BTC, ETH..) that response is for"
                      inserted:
                        type: string
                        example: "2021-08-06 08:23:24"
                        description: "Date and time of the request"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
  /GetAddressScore/:
    get:
      tags:
        - Address Score API (BETA)
      summary: Get Address Score (BETA)
      description: The GetAddressScore API call is used to get an address score that was previously requested with RequestAddressScore API call.
      operationId: getAddressScore
      parameters:
        -
          name: currency
          in: query
          example: "BTC"
          description: "Cryptocurrency symbol (BTC, ETH..) to get address score for"
          required: true
          schema:
            type: string
        -
          name: address
          in: query
          example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
          description: "The wallet address requested to get address score for"
          required: true
          schema:
            type: string
        -
          name: user
          in: query
          example: "f854cc1d-4715-4380-be66-6c3fd3b0a752"
          description: "Account ID of a Sub-Merchant you are calling API endpoint for."
          schema:
            type: string
      responses:
        "200":
          description: Successful operation
          content:
            application/json:
              schema:
                oneOf:
                  - title: Success
                    type: object
                    properties:
                      id:
                        type: string
                        example: "27846ac7-9f56-4b28-a524-dc5d6fd29a01"
                        description: "Address Score Id"
                      address:
                        type: string
                        example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                        description: "The wallet address requested to get address score for"
                      currency:
                        type: string
                        example: "BTC"
                        description: "Cryptocurrency symbol (BTC, ETH..) that response is for"
                      currency_fiat:
                        type: string
                        example: "USD"
                        description: "Fiat symbol (USD, EUR..) that response is for"
                      balance:
                        type: string
                        example: "1234.56"
                        description: "Balance on Wallet in crypto for selected crypto currency"
                      balance_fiat:
                        type: string
                        example: "1234.56"
                        description: "Balance on Wallet in USD for selected crypto currency"
                      outgoing_transactions_count:
                        type: string
                        example: "123"
                        description: "Number of outgoing blockchain transactions in past 180 days"
                      outgoing_transactions_sum:
                        type: string
                        example: "123456.78"
                        description: "Total crypto amount of outgoing blockchain transactions in Past 180 days"
                      outgoing_transactions_sum_fiat:
                        type: string
                        example: "123456.78"
                        description: "Total USD amount of outgoing blockchain transactions in Past 180 days for selected crpyto currency"
                      outgoing_transactions_avg:
                        type: string
                        example: "12.34"
                        description: "Average Payment Amount for outgoing transactions in crypto"
                      outgoing_transactions_avg_fiat:
                        type: string
                        example: "12.34"
                        description: "Average Payment Amount for outgoing transactions in USD"
                      incoming_transactions_count:
                        type: string
                        example: "123"
                        description: "Number of incoming blockchain transactions in past 180 days"
                      incoming_transactions_sum:
                        type: string
                        example: "123456.78"
                        description: "Total crypto amount of incoming blockchain transactions in Past 180 days"
                      incoming_transactions_sum_fiat:
                        type: string
                        example: "123456.78"
                        description: "Total USD amount of incoming blockchain transactions in Past 180 days for selected crypto currency"
                      incoming_transactions_avg:
                        type: string
                        example: "12.34"
                        description: "Average Payment Amount for incoming transactions in crypto"
                      incoming_transactions_avg_fiat:
                        type: string
                        example: "12.34"
                        description: "Average Payment Amount for incoming transactions in USD"
                      period_days:
                        type: string
                        example: "180"
                        description: "Period for report"
                      wallet_type:
                        type: string
                        example: "exchange"
                        description: "Type of wallet if it is well know wallet eg exchange, smart contract, unknown, ..."
                      inserted:
                        type: string
                        example: "2021-08-06 08:23:24"
                        description: "Date and time of the request"
                      processed:
                        type: string
                        example: "27846ac7-9f56-4b28-a524-dc5d6fd29a01"
                        description: "Date and time of finished analysis"
                  - title: Error
                    type: object
                    properties:
                      err:
                        type: string
                        example: "Permission denied!"
                        description: "Error description"
                      err_code:
                        type: string
                        example: "actionNotAllowed"
                        description: "Optional - Error code"
                      additional:
                        type: object
                        description: "Optional - additional info about error"
      security:
        - BasicAuth: []
components:
  securitySchemes:
    BasicAuth:
      type: http
      scheme: basic

x-webhooks:
  Payment status change:
    post:
      summary: Payment status change
      description: |
        ###### Webhook / Instant Payment Notification (IPN)

        Setup a webhook notifications URL to be notified when a payment status changes.

        After receiving a webhook you should use the [CheckPayment](#tag/Payment-API/operation/paymentCheckPayment) API call to retrieve the current status for the payment.
        Security warning: when using a reference_no always validate that it matches the reference_no from the CheckPayment API response.

      operationId: paymentStatusChange
      tags:
        - Payment webhooks
      requestBody:
        content:
          application/json:
            schema:
              type: object
              properties:
                pos_id:
                  type: string
                  example: "POS1"
                  description: "Point of service identification number"
                currency:
                  type: string
                  example: "BTC"
                  description: "Cryptocurrency symbol (BTC, ETH..)"
                payment_id:
                  type: string
                  example: "123e4567-e89b-12d3-a456-426614174000"
                  description: "Payment ID"
                reference_no:
                  type: string
                  example: "12-23-456"
                  description: "Reference number"
                address:
                  type: string
                  example: "38wGZr2xLgbHWsYrsNCER1C9mZkNHwyd69"
                  description: "Blockchain address"
      responses:
        "200":
          description: Return a 200 status to indicate that the data was received successfully
  Sub-Merchant state changes:
    post:
      summary: Sub-Merchant State Change
      description: |
        ###### Webhook

        Setup the webhook notifications URL to be notified when a sub-merchant state changes.

        After receiving a webhook you should use the [GetUser](#tag/SubMerchant-API/operation/getUser) API call to retrieve the current status for the sub-merchant.

      operationId: subMerchantStateChange
      tags:
        - Sub-Merchant webhooks
      requestBody:
        content:
          application/json:
            schema:
              type: object
              required:
                - user
              properties:
                user:
                  type: string
                  example: "11111111-2222-3333-4444-555555555555"
                  description: User ID
      responses:
        "200":
          description: Return a 200 status to indicate that the data was received successfully
