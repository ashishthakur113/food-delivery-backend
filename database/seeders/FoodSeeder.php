<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Food;

class FoodSeeder extends Seeder
{
  
    public function run(): void
    {
           $foods = [
           [
               "name" => "Greek salad",
               "image" => "food_1.png",
               "price" => 12,
               "description" => "Fresh Mediterranean salad with feta cheese, olives, tomatoes, cucumbers, and oregano dressing.",
               "category" => "Salad",
               "type" => "veg",
               "user_id" => 1
           ],
           [
               "name" => "Veg salad",
               "image" => "food_2.png",
               "price" => 18,
               "description" => "Colorful mixed vegetable salad with lettuce, bell peppers, carrots, and light vinaigrette.",
               "category" => "Salad",
               "type" => "veg",
               "user_id" => 1
           ],
           [
               "name" => "Clover Salad",
               "image" => "food_3.png",
               "price" => 16,
               "description" => "Fresh greens with clover sprouts, cherry tomatoes, and lemon-herb dressing.",
               "category" => "Salad",
               "type" => "veg",
               "user_id" => 1
           ],
           [
               "name" => "Chicken Salad",
               "image" => "food_4.png",
               "price" => 24,
               "description" => "Grilled chicken strips on bed of fresh greens with honey mustard dressing.",
               "category" => "Salad",
               "type" => "non-veg",
               "user_id" => 1
           ],
           [
               "name" => "Lasagna Rolls",
               "image" => "food_5.png",
               "price" => 14,
               "description" => "Spinach and ricotta cheese rolled in pasta sheets with marinara sauce.",
               "category" => "Rolls",
               "type" => "veg",
               "user_id" => 1
           ],
           [
               "name" => "Peri Peri Rolls",
               "image" => "food_6.png",
               "price" => 12,
               "description" => "Spicy peri peri chicken strips wrapped in soft tortilla with veggies.",
               "category" => "Rolls",
               "type" => "non-veg",
               "user_id" => 1
           ],
           [
               "name" => "Chicken Rolls",
               "image" => "food_7.png",
               "price" => 20,
               "description" => "Tender chicken tikka wrapped in paratha with mint chutney and onions.",
               "category" => "Rolls",
               "type" => "non-veg",
               "user_id" => 1
           ],
           [
               "name" => "Veg Rolls",
               "image" => "food_8.png",
               "price" => 15,
               "description" => "Mixed vegetable filling seasoned with spices, wrapped in crispy spring roll wrapper.",
               "category" => "Rolls",
               "type" => "veg",
               "user_id" => 1
           ],
           [
               "name" => "Ripple Ice Cream",
               "image" => "food_9.png",
               "price" => 14,
               "description" => "Vanilla ice cream with chocolate ripple swirls and fudge pieces.",
               "category" => "Deserts",
               "type" => "veg",
               "user_id" => 1
           ],
           [
               "name" => "Fruit Ice Cream",
               "image" => "food_10.png",
               "price" => 22,
               "description" => "Creamy ice cream loaded with fresh seasonal fruits and fruit syrup.",
               "category" => "Deserts",
               "type" => "veg",
               "user_id" => 1
           ],
           [
               "name" => "Jar Ice Cream",
               "image" => "food_11.png",
               "price" => 10,
               "description" => "Artisanal ice cream served in a mason jar with toppings of your choice.",
               "category" => "Deserts",
               "type" => "veg",
               "user_id" => 1
           ],
           [
               "name" => "Vanilla Ice Cream",
               "image" => "food_12.png",
               "price" => 12,
               "description" => "Classic vanilla bean ice cream, smooth and creamy with real vanilla flavor.",
               "category" => "Deserts",
               "type" => "veg",
               "user_id" => 1
           ],
           [
               "name" => "Chicken Sandwich",
               "image" => "food_13.png",
               "price" => 12,
               "description" => "Grilled chicken breast with lettuce, tomato, and special sauce on toasted bread.",
               "category" => "Sandwich",
               "type" => "non-veg",
               "user_id" => 1
           ],
           [
               "name" => "Vegan Sandwich",
               "image" => "food_14.png",
               "price" => 18,
               "description" => "Plant-based patty with avocado, sprouts, and vegan mayo on whole wheat bread.",
               "category" => "Sandwich",
               "type" => "veg",
               "user_id" => 1
           ],
           [
               "name" => "Grilled Sandwich",
               "image" => "food_15.png",
               "price" => 16,
               "description" => "Three cheese blend grilled to perfection with herb butter on sourdough.",
               "category" => "Sandwich",
               "type" => "veg",
               "user_id" => 1
           ],
           [
               "name" => "Bread Sandwich",
               "image" => "food_16.png",
               "price" => 24,
               "description" => "Classic club sandwich with turkey, bacon, lettuce, tomato, and mayo.",
               "category" => "Sandwich",
               "type" => "non-veg",
               "user_id" => 1
           ],
        [
            "name" => "Cup Cake",
            "image" => "food_17.png",
            "price" => 14,
            "description" => "Moist vanilla cupcake with creamy buttercream frosting and sprinkles.",
            "category" => "Cake",
            "type" => "veg",
            "user_id" => 1
        ],
        [
            "name" => "Vegan Cake",
            "image" => "food_18.png",
            "price" => 12,
            "description" => "Chocolate cake made without eggs or dairy, topped with vegan chocolate ganache.",
            "category" => "Cake",
            "type" => "veg",
            "user_id" => 1
        ],
        [
            "name" => "Butterscotch Cake",
            "image" => "food_19.png",
            "price" => 20,
            "description" => "Layers of vanilla sponge soaked in butterscotch syrup with caramel frosting.",
            "category" => "Cake",
            "type" => "veg",
            "user_id" => 1
        ],
        [
            "name" => "Sliced Cake",
            "image" => "food_20.png",
            "price" => 15,
            "description" => "Freshly baked pound cake slices served with seasonal fruit compote.",
            "category" => "Cake",
            "type" => "veg",
            "user_id" => 1
        ],
        [
            "name" => "Garlic Mushroom",
            "image" => "food_21.png",
            "price" => 14,
            "description" => "Button mushrooms sautéed in garlic butter with fresh herbs and white wine.",
            "category" => "Pure Veg",
            "type" => "veg",
            "user_id" => 1
        ],
        [
            "name" => "Fried Cauliflower",
            "image" => "food_22.png",
            "price" => 22,
            "description" => "Crispy fried cauliflower florets tossed in spicy Schezwan sauce.",
            "category" => "Pure Veg",
            "type" => "veg",
            "user_id" => 1
        ],
        [
            "name" => "Mix Veg Pulao",
            "image" => "food_23.png",
            "price" => 10,
            "description" => "Fragrant basmati rice cooked with mixed vegetables and Indian spices.",
            "category" => "Pure Veg",
            "type" => "veg",
            "user_id" => 1
        ],
        [
            "name" => "Rice Zucchini",
            "image" => "food_24.png",
            "price" => 12,
            "description" => "Zucchini stuffed with herbed rice and baked with cheese topping.",
            "category" => "Pure Veg",
            "type" => "veg",
            "user_id" => 1
        ],
        [
            "name" => "Cheese Pasta",
            "image" => "food_25.png",
            "price" => 12,
            "description" => "Penne pasta in creamy four-cheese sauce with a hint of black pepper.",
            "category" => "Pasta",
            "type" => "veg",
            "user_id" => 1
        ],
        [
            "name" => "Tomato Pasta",
            "image" => "food_26.png",
            "price" => 18,
            "description" => "Spaghetti in fresh tomato basil sauce with garlic and olive oil.",
            "category" => "Pasta",
            "type" => "veg",
            "user_id" => 1
        ],
        [
            "name" => "Creamy Pasta",
            "image" => "food_27.png",
            "price" => 16,
            "description" => "Fettuccine in rich Alfredo sauce with mushrooms and Parmesan cheese.",
            "category" => "Pasta",
            "type" => "veg",
            "user_id" => 1
        ],
        [
            "name" => "Chicken Pasta",
            "image" => "food_28.png",
            "price" => 24,
            "description" => "Penne pasta with grilled chicken strips in creamy tomato sauce.",
            "category" => "Pasta",
            "type" => "non-veg",
            "user_id" => 1
        ],
        [
            "name" => "Butter Noodles",
            "image" => "food_29.png",
            "price" => 14,
            "description" => "Hakka noodles tossed in garlic butter with seasonal vegetables.",
            "category" => "Noodles",
            "type" => "veg",
            "user_id" => 1
        ],
        [
            "name" => "Veg Noodles",
            "image" => "food_30.png",
            "price" => 12,
            "description" => "Stir-fried noodles with bell peppers, carrots, beans, and soy sauce.",
            "category" => "Noodles",
            "type" => "veg",
            "user_id" => 1
        ],
        [
            "name" => "Somen Noodles",
            "image" => "food_31.png",
            "price" => 20,
            "description" => "Thin Japanese wheat noodles served chilled with dipping sauce.",
            "category" => "Noodles",
            "type" => "veg",
            "user_id" => 1
        ],
        [
            "name" => "Cooked Noodles",
            "image" => "food_32.png",
            "price" => 15,
            "description" => "Chicken chow mein with shredded chicken, cabbage, and oyster sauce.",
            "category" => "Noodles",
            "type" => "non-veg",
            "user_id" => 1
        ]
     ];   
        
     foreach($foods as $food){
             Food::create($food);
          }
    }
}       
   