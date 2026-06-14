# Random K9s
*This exercise involves application logic, consuming 3rd party APIs and developing an API endpoint.*

Recently one of our partner veterinary clinics “K9 Squad” requested us to build them a small application to serve a random dog image with an interesting fact about dogs on their client facing software to make it more attractive. During the requirement capturing and grooming phases, our business analysts have figured out that we can use the following online resources to find what we need without the need to store anything on our side.

**[Dog Facts API](https://dukengn.github.io/Dog-facts-API/)**
> Endpoint to give you one random fact : https://dog-facts-api.herokuapp.com/api/v1/resources/dogs?number=1


[Random Dog API](https://random.dog/woof.json)
> This will give you a link to a random image or a video of a dog. We need to make sure that it is the images that we are displaying (assume the URL ends with .jpg) and the file size is less than 300kB to allow loading faster.


Since you are a new and promising software engineer, the development team would like to give you the opportunity to have a go at it. 

Your mission, should you choose to accept it, is to create a proof-of-concept (PoC) API endpoint that will respond with the URL to a random image and a random fact for every request.

**Instructions**
- Branch off from `master` and commit the code to your branch.
- Submit a pull-request from your branch to the `master` branch.
- Make sure to include a README with the set-up instructions.


**For extra point**
- Include the necessary automated tests.


**For more extra points**
- It is generally accepted that facts with numbers look more legitimate and valid. Improve the API to return only the facts with numbers.


**For even more extra points**
- Document the developed API using a documentation format you are familiar with.
