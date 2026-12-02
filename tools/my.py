import pandas as pd
import puzzlebox as box
ant = box.Ant()
ant.walk()



ants = box.AntRow( 4 )
ants[1].walk()




rocket = box.Rocket( )
ants = box.AntRow( 3 )
candle = box.Candle( flame=True )
ants.walk( )


import matplotlib.pyplot as plt

x = [1,2,3,4,5,6]
y = [1,8,1,8,1,8]
plt.plot(x, y)
plt.show()


x = [0, 50, 100]
y = [10, 1, 4]
plt.plot(x, y, color='red')



months = pd.read_csv('days-per-month.csv')
months